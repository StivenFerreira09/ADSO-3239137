<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;
final class ArchitectureTest extends TestCase {
 public function test_rental_rules_do_not_depend_on_laravel():void {$content=file_get_contents(app_path('Domain/RentalRules.php'));$this->assertStringNotContainsString('Illuminate\\', $content);$this->assertStringNotContainsString('Facades\\DB', $content);}
}
