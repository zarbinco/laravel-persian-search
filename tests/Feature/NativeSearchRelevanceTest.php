<?php

namespace Zarbinco\PersianSearch\Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Zarbinco\PersianSearch\Candidates\SearchDocumentField;
use Zarbinco\PersianSearch\Contracts\SearchCandidateDriver;
use Zarbinco\PersianSearch\Facades\PersianSearch;
use Zarbinco\PersianSearch\Indexing\SearchDocument;
use Zarbinco\PersianSearch\Ranking\SearchRankingPolicyFactory;
use Zarbinco\PersianSearch\Ranking\SearchRankTier;
use Zarbinco\PersianSearch\Search\QueryVariantSource;
use Zarbinco\PersianSearch\Search\SearchResult;
use Zarbinco\PersianSearch\Search\SearchResults;
use Zarbinco\PersianSearch\Tests\TestCase;
use Zarbinco\PersianSearch\Text\SearchTextPipeline;

final class NativeSearchRelevanceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config()->set([
            'persian-search.index.sync_on_save' => false,
            'persian-search.locale_bridge.enabled' => false,
            'persian-search.suggestions.enabled' => false,
            'persian-search.synonyms.enabled' => false,
            'persian-search.keyboard.enabled' => false,
            'persian-search.spelling.enabled' => false,
            'persian-search.spelling.phonetic.enabled' => false,
            'persian-search.spelling.segmentation.enabled' => false,
            'persian-search.contextual.enabled' => false,
        ]);
        $migration = require __DIR__.'/../../database/migrations/create_persian_search_documents_table.php';
        $migration->up();
    }

    public function test_native_results_opt_in_ranks_the_literal_partial_returned_by_the_database(): void
    {
        config()->set('persian-search.ranking.partial_matches', true);
        $this->index('target', 'پکیج دیواری');

        $results = $this->results('پکی');

        $this->assertCount(1, app(SearchCandidateDriver::class)->candidates($results->query));
        $this->assertCount(1, $results->items());
        $this->assertSame('target', $results->items()[0]->record->source_key);
        $this->assertSame('token_prefix', $results->items()[0]->rank->tier->value);
        $this->assertSame(['پکی'], $results->items()[0]->rank->matchedTokens);
    }

    /** @param list<string> $matchedTerms */
    #[DataProvider('nativeQueries')]
    public function test_native_results_rank_normalized_partial_queries(string $query, string $title, array $matchedTerms): void
    {
        config()->set('persian-search.ranking.partial_matches', true);
        $this->index('target', $title);
        $this->index('unrelated', 'شیر کنترل فشار');

        $results = $this->results($query)->items();

        $this->assertSame(['target'], array_map(static fn (SearchResult $result): string => $result->record->source_key, $results));
        $this->assertSame(SearchRankTier::TokenPrefix, $results[0]->rank->tier);
        $this->assertSame($matchedTerms, $results[0]->rank->matchedTokens);
        $this->assertTrue($results[0]->rank->hasFullCoverage());
        $this->assertSame(QueryVariantSource::Original, $results[0]->rank->variant->source);
        $this->assertSame([], $this->results('غیرمرتبط')->items());
    }

    /** @return array<string, array{string, string, list<string>}> */
    public static function nativeQueries(): array
    {
        return [
            'Persian prefix' => ['ترمو', 'ترموستات', ['ترمو']],
            'incomplete second token' => ['رادیاتور پن', 'رادیاتور پنلی', ['رادیاتور', 'پن']],
            'Latin prefix' => ['Ecod', 'Ecodens', ['ecod']],
            'identifier prefix' => ['CH4', 'CH40', ['ch4']],
            'half space and ordinary whitespace' => ["پکیج\u{200C}دیوا", 'پکیج  دیواری', ['پکیج', 'دیوا']],
            'mixed Persian and Latin with Persian digits' => ['پکیج CH۴', 'پکیج CH40', ['پکیج', 'ch4']],
        ];
    }

    public function test_native_relevance_orders_exact_whole_token_prefix_and_literal_substring(): void
    {
        config()->set('persian-search.ranking.partial_matches', true);
        $this->index('substring', 'سوپکی تجهیزات');
        $this->index('prefix', 'پکیج دیواری');
        $this->index('whole', 'تجهیزات پکی زمینی');
        $this->index('exact', 'پکی');

        $results = $this->results('پکی')->items();

        $this->assertSame(['exact', 'whole', 'prefix', 'substring'], array_map(
            static fn (SearchResult $result): string => $result->record->source_key,
            $results,
        ));
        $this->assertSame(
            [SearchRankTier::ExactTitle, SearchRankTier::TitlePhrase, SearchRankTier::TokenPrefix, SearchRankTier::LiteralSubstring],
            array_map(static fn (SearchResult $result): SearchRankTier => $result->rank->tier, $results),
        );
        $this->assertGreaterThan($results[3]->rank->tierScore, $results[2]->rank->tierScore);
        $this->assertSame(['پکی'], $results[3]->rank->matchedTokens);
    }

    #[DataProvider('identifierQueries')]
    public function test_configured_exact_keyword_precedence_preserves_titles_and_identifier_discovery(string $query): void
    {
        config()->set([
            'persian-search.ranking.partial_matches' => true,
            'persian-search.ranking.exact_field_precedence' => ['normalized_keywords', 'normalized_title'],
        ]);
        $this->index('title-only', 'CH40');
        $this->index('coded', 'پکیج دیواری', keywords: 'CH40');
        $this->index('description', 'راهنمای مشخصات', content: 'درباره مدل CH40');

        $exact = $this->results($query)->items();
        $title = $this->results('پکیج دیواری')->items();
        $partial = $this->results('CH4')->items();
        $mixed = $this->results('پکیج CH40')->items();

        $this->assertSame(['coded', 'title-only', 'description'], array_map(
            static fn (SearchResult $result): string => $result->record->source_key,
            $exact,
        ));
        $this->assertSame(SearchRankTier::ExactField, $exact[0]->rank->tier);
        $this->assertSame(SearchDocumentField::Keywords, $exact[0]->rank->field);
        $this->assertSame(['ch40'], $exact[0]->rank->matchedTokens);
        $this->assertSame('پکیج دیواری', $exact[0]->record->normalized_title);
        $this->assertSame('coded', $title[0]->record->source_key);
        $this->assertSame(SearchRankTier::ExactTitle, $title[0]->rank->tier);
        $this->assertSame('coded', $partial[1]->record->source_key);
        $this->assertSame(SearchRankTier::TokenPrefix, $partial[1]->rank->tier);
        $this->assertSame('coded', $mixed[0]->record->source_key);
        $this->assertSame(['پکیج', 'ch40'], $mixed[0]->rank->matchedTokens);
        $this->assertTrue($mixed[0]->rank->hasFullCoverage());
    }

    /** @return array<string, array{string}> */
    public static function identifierQueries(): array
    {
        return [
            'Persian digits' => ['CH۴۰'],
            'Latin digits and lower case' => ['ch40'],
        ];
    }

    #[DataProvider('defaultConfigurations')]
    public function test_default_relevance_keeps_title_precedence_and_ignores_literal_only_hits(bool $legacyConfig): void
    {
        if ($legacyConfig) {
            config()->set('persian-search.ranking', ['tier_scores' => SearchRankingPolicyFactory::defaults()]);
        }

        $this->index('title-only', 'CH40');
        $this->index('coded', 'پکیج دیواری', keywords: 'CH40');

        $exact = $this->results('CH40')->items();
        $partial = $this->results('پکی');

        $this->assertSame(['title-only', 'coded'], array_map(
            static fn (SearchResult $result): string => $result->record->source_key,
            $exact,
        ));
        $this->assertSame(SearchRankTier::ExactTitle, $exact[0]->rank->tier);
        $this->assertSame(SearchRankTier::KeywordsPhrase, $exact[1]->rank->tier);
        $this->assertCount(1, app(SearchCandidateDriver::class)->candidates($partial->query));
        $this->assertSame([], $partial->items());
    }

    /** @return array<string, array{bool}> */
    public static function defaultConfigurations(): array
    {
        return [
            'current package defaults' => [false],
            'legacy configuration without the new keys' => [true],
        ];
    }

    public function test_exact_field_precedence_can_be_enabled_without_partial_matching(): void
    {
        config()->set('persian-search.ranking.exact_field_precedence', ['normalized_keywords', 'normalized_title']);
        $this->index('title-only', 'CH40');
        $this->index('coded', 'پکیج دیواری', keywords: 'CH40');

        $this->assertSame('coded', $this->results('ch40')->items()[0]->record->source_key);
        $this->assertSame([], $this->results('CH4')->items());
    }

    private function results(string $query): SearchResults
    {
        return PersianSearch::query($query)->locale('fa')->partition('public')->results();
    }

    private function index(string $key, string $title, ?string $keywords = null, ?string $content = null): void
    {
        $text = app(SearchTextPipeline::class);
        PersianSearch::indexDocument(new SearchDocument(
            partition: 'public',
            sourceKey: $key,
            sourceType: 'page',
            sourceId: null,
            locale: 'fa',
            title: $title,
            excerpt: null,
            normalizedTitle: $text->prepare($title, 'fa')->normalized,
            normalizedExcerpt: null,
            normalizedKeywords: $keywords === null ? null : $text->prepare($keywords, 'fa')->normalized,
            normalizedContent: $content === null ? null : $text->prepare($content, 'fa')->normalized,
        ));
    }
}
