<?php
namespace Tests\Feature;
use Tests\TestCase;
class PublicPagesTest extends TestCase {
 public function test_home_page_is_available():void{$this->get('/')->assertOk()->assertSee('EcoCity');}
 public function test_public_pages_are_available():void{$this->get('/about')->assertOk();$this->get('/events')->assertOk();$this->get('/volunteer')->assertOk();}
}
