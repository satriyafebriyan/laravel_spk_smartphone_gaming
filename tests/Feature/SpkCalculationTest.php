<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpkCalculationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }
    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('SPK Gaming Phone');
        $response->assertSee('Xiaomi Redmi K70 Ultra');
    }

    public function test_ahp_and_topsis_results_match_research_excel(): void
    {
        $response = $this->getJson('/api/state');
        $response->assertOk();

        $json = $response->json();

        $this->assertCount(127, $json['data']);
        $this->assertEqualsWithDelta(6.133744, $json['ahp']['lam'], 0.000002);
        $this->assertEqualsWithDelta(0.026749, $json['ahp']['CI'], 0.000002);
        $this->assertEqualsWithDelta(0.021572, $json['ahp']['CR'], 0.000002);
        $this->assertTrue($json['ahp']['consistent']);

        $topOrder = $json['topsis']['order'];
        $this->assertSame('Xiaomi Redmi K70 Ultra 12/256', $json['data'][$topOrder[0]]['nama']);
        $this->assertEqualsWithDelta(0.851564, $json['topsis']['V'][$topOrder[0]], 0.000002);
        $this->assertSame('vivo iQOO Neo9S Pro 12/256', $json['data'][$topOrder[1]]['nama']);
        $this->assertEqualsWithDelta(0.8430, $json['topsis']['V'][$topOrder[1]], 0.0001);
        $this->assertSame('vivo iQOO 12 12/256', $json['data'][$topOrder[2]]['nama']);
        $this->assertEqualsWithDelta(0.8121, $json['topsis']['V'][$topOrder[2]], 0.0001);

        // Check sensitivity "Harga dominan (50%)"
        $hargaDom = collect($json['scenarios'])->firstWhere('scenario', 'Harga dominan (50%)');
        $this->assertNotNull($hargaDom);
        $this->assertSame('vivo iQOO Z9 Turbo 12/256', $hargaDom['rank1']);
        $this->assertSame(6, $hargaDom['base_champ_rank']);
    }

    public function test_monte_carlo_and_csv_exports(): void
    {
        $mc = $this->postJson('/api/sensitivity/monte-carlo');
        $mc->assertOk();
        $first = $mc->json('results.0');
        $this->assertSame('Xiaomi Redmi K70 Ultra 12/256', $first['nama']);
        $this->assertEquals(100.0, $first['percentage']);

        $this->get('/export/template')->assertOk();
        $this->get('/export/dataset')->assertOk();
        $this->get('/export/results')->assertOk();
    }
}
