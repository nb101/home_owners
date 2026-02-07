<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadHomeownersControllerTest extends TestCase
{
    /** @test */
    public function it_requires_a_csv_file()
    {
        $response = $this->post(route('upload.names'));

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['csv_file']);
    }

    /** @test */
    public function it_only_accepts_csv_files()
    {
        $file = UploadedFile::fake()->create('document.pdf', 100);

        $response = $this->post(route('upload.names'), [
            'csv_file' => $file,
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['csv_file']);
    }

    /** @test */
    public function it_parses_a_csv_file_and_returns_json()
    {
        $csv = $this->createTestCsv([
            'homeowner',
            'Mr John Smith',
            'Mrs Jane Smith',
        ]);

        $response = $this->post(route('upload.names'), [
            'csv_file' => $csv,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            [
                'title' => 'Mr',
                'first_name' => 'John',
                'last_name' => 'Smith',
                'initial' => null,
            ],
            [
                'title' => 'Mrs',
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'initial' => null,
            ],
        ]);
    }

    /** @test */
    public function it_handles_names_with_initials()
    {
        $csv = $this->createTestCsv([
            'homeowner',
            'Mr M Mackie',
            'Mr F. Fredrickson',
        ]);

        $response = $this->post(route('upload.names'), [
            'csv_file' => $csv,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            [
                'title' => 'Mr',
                'first_name' => null,
                'last_name' => 'Mackie',
                'initial' => 'M',
            ],
            [
                'title' => 'Mr',
                'first_name' => null,
                'last_name' => 'Fredrickson',
                'initial' => 'F',
            ],
        ]);
    }

    /** @test */
    public function it_handles_multiple_people_separated_by_and()
    {
        $csv = $this->createTestCsv([
            'homeowner',
            'Mr Tom Staff and Mr John Doe',
        ]);

        $response = $this->post(route('upload.names'), [
            'csv_file' => $csv,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            [
                'title' => 'Mr',
                'first_name' => 'Tom',
                'last_name' => 'Staff',
                'initial' => null,
            ],
            [
                'title' => 'Mr',
                'first_name' => 'John',
                'last_name' => 'Doe',
                'initial' => null,
            ],
        ]);
    }

    /** @test */
    public function it_handles_shared_last_names()
    {
        $csv = $this->createTestCsv([
            'homeowner',
            'Mr and Mrs Smith',
            'Dr & Mrs Joe Bloggs',
        ]);

        $response = $this->post(route('upload.names'), [
            'csv_file' => $csv,
        ]);

        $response->assertStatus(200);

        $data = $response->json();

        $this->assertEquals('Mr', $data[0]['title']);
        $this->assertEquals('Smith', $data[0]['last_name']);
        $this->assertNull($data[0]['first_name']);

        $this->assertEquals('Mrs', $data[1]['title']);
        $this->assertEquals('Smith', $data[1]['last_name']);
        $this->assertNull($data[1]['first_name']);

        $this->assertEquals('Dr', $data[2]['title']);
        $this->assertEquals('Joe', $data[2]['first_name']);
        $this->assertEquals('Bloggs', $data[2]['last_name']);

        $this->assertEquals('Mrs', $data[3]['title']);
        $this->assertEquals('Joe', $data[3]['first_name']);
        $this->assertEquals('Bloggs', $data[3]['last_name']);
    }

    /** @test */
    public function it_handles_all_example_cases()
    {
        $csv = $this->createTestCsv([
            'homeowner',
            'Mr John Smith',
            'Mrs Jane Smith',
            'Mister John Doe',
            'Mr Bob Lawblaw',
            'Mr and Mrs Smith',
            'Mr Craig Charles',
            'Mr M Mackie',
            'Mrs Jane McMaster',
            'Mr Tom Staff and Mr John Doe',
            'Dr P Gunn',
            'Dr & Mrs Joe Bloggs',
            'Ms Claire Robbo',
            'Prof Alex Brogan',
            'Mrs Faye Hughes-Eastwood',
            'Mr F. Fredrickson',
        ]);

        $response = $this->post(route('upload.names'), [
            'csv_file' => $csv,
        ]);

        $response->assertStatus(200);

        $data = $response->json();
        $this->assertCount(18, $data);

        $this->assertEquals('Mr', $data[0]['title']);
        $this->assertEquals('John', $data[0]['first_name']);
        $this->assertEquals('Smith', $data[0]['last_name']);

        $hyphenatedPerson = collect($data)->firstWhere('last_name', 'Hughes-Eastwood');
        $this->assertNotNull($hyphenatedPerson);
        $this->assertEquals('Mrs', $hyphenatedPerson['title']);
        $this->assertEquals('Faye', $hyphenatedPerson['first_name']);
    }

    /**
     * Helper method to create a test CSV file
     */
    protected function createTestCsv(array $lines): UploadedFile
    {
        $content = implode("\n", $lines);

        return UploadedFile::fake()->createWithContent(
            'test.csv',
            $content
        );
    }
}
