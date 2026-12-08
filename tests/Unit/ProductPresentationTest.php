<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Product;
use App\Models\Type;
use App\Support\ProductPresentation;
use App\Support\SeoContent;
use Tests\TestCase;

class ProductPresentationTest extends TestCase
{
    public function testInteriorProductCardsUseTheirCategoryOrExplicitLegacyType()
    {
        $sahara = $this->product('Сахара', 'sahara', $this->category('DOORME', 'Міжкімнатні двері'));
        $pekin = $this->product('Полотно міжкімнатне Пекін New', 'polotno-mizhkimnatne-pekin-new');
        $alaska = $this->product('Аляска', 'aliaska', $this->category('Для будинку', 'Вхідні двері'));

        foreach ([$sahara, $pekin] as $product) {
            $html = view('client.products.shared.card-type', ['cardProduct' => $product])->render();
            $this->assertStringContainsString('Міжкімнатні двері', $html);
            $this->assertStringNotContainsString('Вхідні', $html);
            $this->assertStringNotContainsString('ДСТУ', $html);
        }

        $html = view('client.products.shared.card-type', ['cardProduct' => $alaska])->render();
        $this->assertStringContainsString('Вхідні двері', $html);
    }

    public function testUnclassifiedAndUnpublishedCategoriesDoNotYieldAnEntranceLabel()
    {
        $product = $this->product('Без категорії', 'unsorted', $this->category('Вхідні двері', null, false));

        $this->assertNull(ProductPresentation::kind($product));
        $html = view('client.products.shared.card-type', ['cardProduct' => $product])->render();
        $this->assertStringNotContainsString('product-card-type', $html);
    }

    public function testInteriorDetailsKeepExplicitSpecsButNotEntranceDefaults()
    {
        $product = $this->product('Полотно міжкімнатне Сахара', 'polotno-mizhkimnatne-sahara');
        $product->extra_fields = ['specs' => ['Покриття' => 'Ламінат']];

        $this->assertSame(['Покриття' => 'Ламінат'], SeoContent::productExtraFor($product)['specs']);
        $this->assertSame([], SeoContent::productFaq($product));

        $alaska = $this->product('Двері вхідні Аляска', 'vkhidni-dveri-aliaska');
        $this->assertArrayHasKey('Товщина металу', SeoContent::productExtraFor($alaska)['specs']);
        $this->assertNotEmpty(SeoContent::productFaq($alaska));
    }

    private function category($title, $type, $published = true)
    {
        $category = new Category(['title' => $title, 'published' => $published]);
        return $category->setRelation('type', $type ? new Type(['title' => $type]) : null);
    }

    private function product($title, $alias, Category $category = null)
    {
        $product = new Product(['title' => $title, 'alias' => $alias]);
        return $product->setRelation('categories', collect($category ? [$category] : []));
    }
}
