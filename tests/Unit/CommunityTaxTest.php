<?php

namespace Tests\Unit;

use App\Support\CommunityTax;
use Tests\TestCase;

class CommunityTaxTest extends TestCase
{
    public function test_the_tax_follows_section_157(): void
    {
        $this->assertSame(5.0, CommunityTax::for(0));
        $this->assertSame(5.0, CommunityTax::for(999.99));
        $this->assertSame(6.0, CommunityTax::for(1000));
        $this->assertSame(255.0, CommunityTax::for(250000));
        $this->assertSame(5005.0, CommunityTax::for(5000000));
        $this->assertSame(5005.0, CommunityTax::for(99999999));
    }
}
