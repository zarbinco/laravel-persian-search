<?php

namespace Zarbinco\PersianSearch\Ranking;

use LogicException;
use Zarbinco\PersianSearch\Candidates\SearchDocumentField;
use Zarbinco\PersianSearch\Exceptions\InvalidSearchRankingConfigurationException;

final readonly class SearchRankingPolicy
{
    /** @var array<string, int> */
    public array $tierScores;

    /** @var array{partialMatches: bool, exactFieldPrecedence: array<string, int>} */
    private array $matchingOptions; // @phpstan-ignore property.uninitializedReadonly (Default policies carry no opt-in state.)

    /** @param array<string, mixed> $tierScores */
    public function __construct(array $tierScores)
    {
        $expected = array_map(static fn (SearchRankTier $tier): string => $tier->value, SearchRankTier::ordered());
        $actual = array_keys($tierScores);
        $missing = array_values(array_diff($expected, $actual));
        $unknown = array_values(array_diff($actual, $expected));

        if ($missing !== []) {
            throw InvalidSearchRankingConfigurationException::forValue(
                'persian-search.ranking.tier_scores',
                $missing,
                'is missing required tier scores',
            );
        }

        if ($unknown !== []) {
            throw InvalidSearchRankingConfigurationException::forValue(
                'persian-search.ranking.tier_scores',
                $unknown,
                'contains unknown tier scores',
            );
        }

        $validated = [];
        $previous = null;

        foreach (SearchRankTier::ordered() as $tier) {
            $value = $tierScores[$tier->value];

            if (! is_int($value) || $value < 1) {
                throw InvalidSearchRankingConfigurationException::forValue(
                    "persian-search.ranking.tier_scores.{$tier->value}",
                    $value,
                    'must be a positive integer',
                );
            }

            if ($previous !== null && $value >= $previous) {
                throw InvalidSearchRankingConfigurationException::forValue(
                    "persian-search.ranking.tier_scores.{$tier->value}",
                    $value,
                    'must be strictly lower than the preceding tier score',
                );
            }

            $validated[$tier->value] = $value;
            $previous = $value;
        }

        if (count(array_unique($validated)) !== count($validated)) {
            throw InvalidSearchRankingConfigurationException::forValue(
                'persian-search.ranking.tier_scores',
                $validated,
                'must contain unique scores',
            );
        }

        $this->tierScores = $validated;
    }

    /**
     * @param  array<string, mixed>  $tierScores
     * @param  array<array-key, mixed>  $exactFieldPrecedence
     */
    public static function withMatchingOptions(array $tierScores, bool $partialMatches, array $exactFieldPrecedence): self
    {
        $policy = new self($tierScores);

        if ($partialMatches || $exactFieldPrecedence !== []) {
            $policy->matchingOptions = [ // @phpstan-ignore property.readOnlyAssignNotInConstructor (The factory initializes this property once.)
                'partialMatches' => $partialMatches,
                'exactFieldPrecedence' => self::validateExactFieldPrecedence($exactFieldPrecedence),
            ];
        }

        return $policy;
    }

    public function usesPartialMatches(): bool
    {
        return $this->matchingOptions['partialMatches'] ?? false;
    }

    /** @return array<string, int> */
    public function exactFieldPrecedence(): array
    {
        return $this->matchingOptions['exactFieldPrecedence'] ?? [];
    }

    public function scoreFor(SearchRankTier $tier): int
    {
        return match ($tier) {
            SearchRankTier::ExactField => $this->configuredScoreFor(SearchRankTier::ExactTitle),
            SearchRankTier::TokenPrefix => 300,
            SearchRankTier::LiteralSubstring => 200,
            default => $this->configuredScoreFor($tier),
        };
    }

    private function configuredScoreFor(SearchRankTier $tier): int
    {
        foreach ($this->tierScores as $key => $score) {
            if ($key === $tier->value) {
                return $score;
            }
        }

        throw new LogicException("Validated search ranking tier [{$tier->value}] is unavailable.");
    }

    /**
     * @param  array<array-key, mixed>  $fields
     * @return array<string, int>
     */
    private static function validateExactFieldPrecedence(array $fields): array
    {
        if (! array_is_list($fields)) {
            throw InvalidSearchRankingConfigurationException::forValue(
                'persian-search.ranking.exact_field_precedence',
                $fields,
                'must be a list of normalized document fields',
            );
        }

        $precedence = [];

        foreach ($fields as $position => $field) {
            if (! is_string($field) || SearchDocumentField::tryFrom($field) === null || isset($precedence[$field])) {
                throw InvalidSearchRankingConfigurationException::forValue(
                    'persian-search.ranking.exact_field_precedence',
                    $field,
                    'must contain distinct normalized document fields',
                );
            }

            $precedence[$field] = $position;
        }

        return $precedence;
    }

    /** @return array{tier_scores: array<string, int>} */
    public function toArray(): array
    {
        return ['tier_scores' => $this->tierScores];
    }
}
