"""Seed demo data through the authenticated API using the local Docker clock."""
import argparse
import getpass
import os
import subprocess
import time
from datetime import datetime, timedelta, timezone
from pathlib import Path
from api_client import ApiClient

INFRA = Path(__file__).resolve().parents[1] / 'infra'

NAMES = [
    'Vestido de gala', 'Traje clásico', 'Chaqueta de ceremonia', 'Vestido de época',
    'Sombrero de teatro', 'Disfraz de pirata', 'Disfraz de astronauta', 'Vestuario folclórico',
    'Traje de danza', 'Capa de mago', 'Traje de hada', 'Vestido de princesa',
    'Traje de explorador', 'Disfraz de animal', 'Traje navideño', 'Traje de carnaval',
    'Disfraz de detective', 'Vestuario de payaso', 'Traje medieval', 'Vestido de baile',
]


def require(client, method, path, payload=None, expected=201):
    status, data = client.call(method, path, payload)

    if status != expected:
        raise RuntimeError(
            f'{method} {path}: expected {expected}, received {status}: {data}'
        )

    return data


def switch_clock(client, offset):
    env = dict(
        os.environ,
        RENTAL_CLOCK_OFFSET_DAYS=str(offset)
    )

    subprocess.run(
        [
            'docker', 'compose', 'up', '-d',
            '--no-deps', '--force-recreate', 'api'
        ],
        cwd=INFRA,
        env=env,
        check=True
    )

    for _ in range(60):
        try:
            status, data = client.call('GET', '/health')

            if status == 200 and data.get('status') == 'ok':
                return

        except (OSError, ValueError):
            pass

        time.sleep(2)

    raise RuntimeError('API did not become ready.')


def create_rental(client, customer, costume, offset):
    rental = require(client, 'POST', '/rentals', {
        'customer_id': customer,
        'items': [{'costume_id': costume}],
    })

    rented_at = datetime.fromisoformat(
        rental['rented_at'].replace('Z', '+00:00')
    )

    due_at = datetime.fromisoformat(
        rental['items'][0]['due_at'].replace('Z', '+00:00')
    )

    expected = datetime.now(timezone.utc) + timedelta(days=offset)

    if abs((rented_at - expected).total_seconds()) > 120:
        raise RuntimeError(
            'Rental clock did not apply the expected offset.'
        )

    if due_at - rented_at != timedelta(days=4):
        raise RuntimeError('Rental deadline must be four days.')

    return rental['id']


def seed(client, username, password):
    client.login(username, password)

    categories = require(
        client, 'GET', '/categories', expected=200
    )

    if len(categories) != 5:
        raise RuntimeError(
            'The API must contain exactly 5 categories.'
        )

    for resource in ('costumes', 'customers', 'rentals'):
        data = require(
            client,
            'GET',
            f'/{resource}?page=1&size=1',
            expected=200
        )

        if data['total'] != 0:
            raise RuntimeError(
                'An empty demo database is required. No data was deleted.'
            )

    costumes = []

    for n in range(40):
        costume = require(client, 'POST', '/costumes', {
            'name': f'{NAMES[n % len(NAMES)]} {n+1:02d}',
            'designer': 'Taller Costumes',
            'reference': f'COST-{n+1:05d}',
            'category_id': categories[n % 5]['id'],
            'total_units': 2 + n % 3,
        })

        costumes.append(costume['id'])

    customers = []

    for n in range(10):
        customer = require(client, 'POST', '/customers', {
            'full_name': f'Cliente demostración {n+1:02d}',
            'document_number': f'DEMO-{n+1:04d}',
        })

        customers.append(customer['id'])

    overdue_ids = set()

    try:
        switch_clock(client, -6)

        for n in range(3):
            overdue_ids.add(
                create_rental(
                    client,
                    customers[n],
                    costumes[n],
                    -6
                )
            )

    finally:
        switch_clock(client, 0)

    for n in range(12):
        create_rental(
            client,
            customers[3 + n % 7],
            costumes[n + 3],
            0
        )

    expected_totals = [
        ('costumes', 40),
        ('customers', 10),
        ('rentals', 15),
        ('rentals?status=open', 12)
    ]

    for resource, expected in expected_totals:
        separator = '&' if '?' in resource else '?'

        result = require(
            client,
            'GET',
            f'/{resource}{separator}page=1&size=1',
            expected=200
        )

        if result['total'] != expected:
            raise RuntimeError(
                f'Unexpected total for {resource}: {result["total"]}'
            )

    overdue = require(
        client,
        'GET',
        '/rentals/overdue',
        expected=200
    )['items']

    if (
        len(overdue) != 3
        or {row['rental_id'] for row in overdue} != overdue_ids
    ):
        raise RuntimeError(
            'Expected exactly three overdue rental lines.'
        )

    print(
        'Seed verified: 40 costumes, 10 customers, '
        '15 rentals (12 open, 3 overdue).'
    )


def main():
    parser = argparse.ArgumentParser(
        description='Seed an empty local Costumes demo database.'
    )

    parser.add_argument(
        '--url',
        default='http://localhost:8000/api/v1',
        choices=[
            'http://localhost:8000/api/v1',
            'http://127.0.0.1:8000/api/v1'
        ]
    )

    parser.add_argument(
        '--username',
        default=os.getenv('ADMIN_USERNAME', 'admin')
    )

    args = parser.parse_args()

    password = (
        os.getenv('ADMIN_PASSWORD')
        or getpass.getpass('Administrator password: ')
    )

    client = ApiClient(args.url)

    switch_clock(client, 0)

    seed(client, args.username, password)


if __name__ == '__main__':
    main()
