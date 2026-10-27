<?php

namespace Tests\Unit;

use App\DTOs\AiRecommendation;
use App\Services\AiRecommendationService;
use PHPUnit\Framework\TestCase;

class AiRecommendationUnitTest extends TestCase
{
    /**
     * Test AiRecommendation DTO priority normalization and array mapping.
     */
    public function test_dto_priority_normalization()
    {
        $dtoHigh = new AiRecommendation([
            'title' => 'Pengadaan Minyak Goreng',
            'category' => 'Stok & Pengadaan',
            'priority' => 'high',
            'problem_or_opportunity' => 'Stok kosong dengan riwayat penjualan tinggi',
            'data_evidence' => 'Stok: 0 unit, Penjualan: 12 unit',
            'suggested_action' => 'Restock 20 karton',
            'risk_or_limitation_note' => 'Cek tanggal kedaluwarsa supplier'
        ]);

        $this->assertEquals('Tinggi', $dtoHigh->priority);
        $this->assertEquals('Pengadaan Minyak Goreng', $dtoHigh->title);

        $dtoMedium = new AiRecommendation(['priority' => 'sedang']);
        $this->assertEquals('Sedang', $dtoMedium->priority);

        $dtoLow = new AiRecommendation(['priority' => 'low']);
        $this->assertEquals('Rendah', $dtoLow->priority);

        $array = $dtoHigh->toArray();
        $this->assertArrayHasKey('id', $array);
        $this->assertArrayHasKey('title', $array);
        $this->assertArrayHasKey('category', $array);
        $this->assertArrayHasKey('priority', $array);
        $this->assertArrayHasKey('problem_or_opportunity', $array);
        $this->assertArrayHasKey('data_evidence', $array);
        $this->assertArrayHasKey('suggested_action', $array);
        $this->assertArrayHasKey('risk_or_limitation_note', $array);
    }

    /**
     * Test JSON parser cleans markdown wrappers and extracts structured data.
     */
    public function test_parse_and_validate_json_with_markdown_wrapper()
    {
        $service = new class extends AiRecommendationService {
            public function testParse(string $text): ?array {
                return $this->parseAndValidateJson($text);
            }
        };

        $rawWithFences = "```json\n{\n  \"summary\": \"Kondisi bisnis baik\",\n  \"recommendations\": [\n    {\"title\": \"A\", \"priority\": \"Tinggi\"}\n  ]\n}\n```";
        $parsed = $service->testParse($rawWithFences);

        $this->assertNotNull($parsed);
        $this->assertEquals('Kondisi bisnis baik', $parsed['summary']);
        $this->assertCount(1, $parsed['recommendations']);

        // Invalid JSON returns null
        $invalid = $service->testParse("Bukan format JSON");
        $this->assertNull($invalid);

        // JSON without recommendations key returns null
        $missingKey = $service->testParse("{\"summary\": \"No recs\"}");
        $this->assertNull($missingKey);
    }

    /**
     * Test HTTP error code mapping produces transparent Indonesian explanations.
     */
    public function test_http_error_message_mapping()
    {
        $service = new class extends AiRecommendationService {
            public function testErrorMap(int $status, ?array $body): string {
                return $this->mapHttpErrorMessage($status, $body);
            }
        };

        $msg401 = $service->testErrorMap(401, null);
        $this->assertStringContainsString('Otorisasi API gagal', $msg401);

        $msg429 = $service->testErrorMap(429, null);
        $this->assertStringContainsString('Batas kuota', $msg429);

        $msg500 = $service->testErrorMap(500, null);
        $this->assertStringContainsString('Server penyedia layanan AI', $msg500);
    }

    /**
     * Test response extraction handles Gemini and OpenAI format structures.
     */
    public function test_extract_response_text_for_providers()
    {
        $service = new class extends AiRecommendationService {
            public function testExtract(string $provider, ?array $body): string {
                return $this->extractResponseText($provider, $body);
            }
        };

        // Gemini payload
        $geminiPayload = [
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            ['text' => '{"gemini": true}']
                        ]
                    ]
                ]
            ]
        ];
        $this->assertEquals('{"gemini": true}', $service->testExtract('gemini', $geminiPayload));

        // OpenAI payload
        $openAiPayload = [
            'choices' => [
                [
                    'message' => [
                        'content' => '{"openai": true}'
                    ]
                ]
            ]
        ];
        $this->assertEquals('{"openai": true}', $service->testExtract('openai', $openAiPayload));
    }
}
