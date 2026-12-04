<?php

namespace Zarbinco\PersianSearch\Ranking;

use InvalidArgumentException;
use Zarbinco\PersianSearch\Candidates\SearchDocumentField;
use Zarbinco\PersianSearch\Search\QueryVariant;

final readonly class SearchRank
{
    /** @var list<string> */
    public array $matchedTokens;

    private int $exactFieldPosition; // @phpstan-ignore property.uninitializedReadonly (Only configured exact matches carry a position.)

    /** @param array<int, mixed> $matchedTokens */
    public function __construct(
        public SearchRankTier $tier,
        public int $tierScore,
        public QueryVariant $variant,
        public SearchDocumentField $field,
        array $matchedTokens,
        public int $matchedTokenCount,
        public int $totalTokenCount,
        public int $coverageBasisPoints,
    ) {
        if ($this->tierScore < 1) {
            throw new InvalidArgumentException('Search rank tier score must be positive.');
        }

        $unique = [];

        foreach ($matchedTokens as $token) {
            if (! is_string($token) || $token === '') {
                throw new InvalidArgumentException('Search rank matched tokens must be non-empty strings.');
            }

            $unique[$token] = $token;
        }

        $this->matchedTokens = array_values($unique);

        if ($this->matchedTokenCount !== count($this->matchedTokens)
            || $this->matchedTokenCount < 0
            || $this->totalTokenCount < 0
            || $this->matchedTokenCount > $this->totalTokenCount) {
            throw new InvalidArgumentException('Search rank token counts are inconsistent.');
        }

        if ($this->coverageBasisPoints < 0 || $this->coverageBasisPoints > 10000) {
            throw new InvalidArgumentException('Search rank coverage must be between 0 and 10000 basis points.');
        }

        $expectedField = self::fieldFor($this->tier);

        if ($expectedField !== null && $this->field !== $expectedField) {
            throw new InvalidArgumentException('Search rank field does not correspond to its tier.');
        }
    }

    /** @param list<string> $matchedTokens */
    public static function exactFieldMatch(
        int $tierScore,
        QueryVariant $variant,
        SearchDocumentField $field,
        array $matchedTokens,
        int $position,
    ): self {
        if ($position < 0) {
            throw new InvalidArgumentException('A configured exact field position must be non-negative.');
        }

        $tokenCount = count($matchedTokens);
        $rank = new self(
            $field === SearchDocumentField::Title ? SearchRankTier::ExactTitle : SearchRankTier::ExactField,
            $tierScore,
            $variant,
            $field,
            $matchedTokens,
            $tokenCount,
            $tokenCount,
            10000,
        );
        $rank->exactFieldPosition = $position; // @phpstan-ignore property.readOnlyAssignNotInConstructor (The factory initializes this property once.)

        return $rank;
    }

    public function hasFullCoverage(): bool
    {
        return $this->coverageBasisPoints === 10000;
    }

    public static function compare(self $left, self $right): int
    {
        return self::comparePrecedence($left, $right)
            ?: $right->tierScore <=> $left->tierScore
            ?: $right->variant->priority <=> $left->variant->priority
            ?: $right->coverageBasisPoints <=> $left->coverageBasisPoints
            ?: $right->matchedTokenCount <=> $left->matchedTokenCount
            ?: strcmp($left->variant->fingerprint, $right->variant->fingerprint);
    }

    public static function comparePrecedence(self $left, self $right): int
    {
        return ($left->exactFieldPosition ?? PHP_INT_MAX) <=> ($right->exactFieldPosition ?? PHP_INT_MAX)
            ?: $left->precedence() <=> $right->precedence();
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'tier' => $this->tier->value,
            'tier_score' => $this->tierScore,
            'variant' => $this->variant->toArray(),
            'field' => $this->field->value,
            'matched_tokens' => $this->matchedTokens,
            'matched_token_count' => $this->matchedTokenCount,
            'total_token_count' => $this->totalTokenCount,
            'coverage_basis_points' => $this->coverageBasisPoints,
        ];
    }

    private function precedence(): int
    {
        // Reserve two positions after each existing tier for its field's partial matches.
        return match ($this->tier) {
            SearchRankTier::TokenPrefix => SearchRankTier::anyTokenFor($this->field)->precedence() * 3 + 1,
            SearchRankTier::LiteralSubstring => SearchRankTier::anyTokenFor($this->field)->precedence() * 3 + 2,
            default => $this->tier->precedence() * 3,
        };
    }

    private static function fieldFor(SearchRankTier $tier): ?SearchDocumentField
    {
        return match ($tier) {
            SearchRankTier::ExactTitle,
            SearchRankTier::TitlePrefix,
            SearchRankTier::TitlePhrase,
            SearchRankTier::TitleAllTokens,
            SearchRankTier::TitleAnyToken => SearchDocumentField::Title,
            SearchRankTier::KeywordsPhrase,
            SearchRankTier::KeywordsAllTokens,
            SearchRankTier::KeywordsAnyToken => SearchDocumentField::Keywords,
            SearchRankTier::ExcerptPhrase,
            SearchRankTier::ExcerptAllTokens,
            SearchRankTier::ExcerptAnyToken => SearchDocumentField::Excerpt,
            SearchRankTier::ContentPhrase,
            SearchRankTier::ContentAllTokens,
            SearchRankTier::ContentAnyToken => SearchDocumentField::Content,
            SearchRankTier::ExactField,
            SearchRankTier::TokenPrefix,
            SearchRankTier::LiteralSubstring => null,
        };
    }
}
