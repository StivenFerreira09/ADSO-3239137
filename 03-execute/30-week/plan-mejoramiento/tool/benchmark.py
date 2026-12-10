"""Measure real catalogue search latency; populate 5,000 costumes first."""
import argparse
import getpass
import os
import statistics
import time
from api_client import ApiClient

def main():
    parser=argparse.ArgumentParser()
    parser.add_argument('--url',default='http://localhost:8000/api/v1')
    parser.add_argument('--username',default=os.getenv('ADMIN_USERNAME','admin'))
    args=parser.parse_args()
    c=ApiClient(args.url)
    c.login(args.username,os.getenv('ADMIN_PASSWORD') or getpass.getpass('Password: '))
    samples=[]
    for i in range(30):
        t=time.perf_counter()
        status,_=c.call('GET',f'/costumes?q=Traje&page=1&size=20')
        assert status==200
        samples.append((time.perf_counter()-t)*1000)
    print(f'Median: {statistics.median(samples):.1f} ms; maximum: {max(samples):.1f} ms (30 requests)')
    print('RNF-1 can only be verified with 5,000 actual costumes and response times below 300 ms.')
if __name__=='__main__': main()
