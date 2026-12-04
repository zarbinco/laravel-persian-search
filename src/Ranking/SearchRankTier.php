<?php

namespace Zarbinco\PersianSearch\Ranking;

use Zarbinco\PersianSearch\Candidates\SearchDocumentField;

enum SearchRankTier: string
{
    case ExactTitle = 'exact_title';
    case TitlePrefix = 'title_prefix';
    case TitlePhrase = 'title_phrase';
    case TitleAllTokens = 'title_all_tokens';
    case TitleAnyToken = 'title_any_token';
    case KeywordsPhrase = 'keywords_phrase';
    case KeywordsAllTokens = 'keywords_all_tokens';
    case KeywordsAnyToken = 'keywords_any_token';
    case ExcerptPhrase = 'excerpt_phrase';
    case ExcerptAllTokens = 'excerpt_all_tokens';
    case ExcerptAnyToken = 'excerpt_any_token';
    case ContentPhrase = 'content_phrase';
    case ContentAllTokens = 'content_all_tokens';
    case ContentAnyToken = 'content_any_token';
    case ExactField = 'exact_field';
    case TokenPrefix = 'token_prefix';
    case LiteralSubstring = 'literal_substring';

    public static function anyTokenFor(SearchDocumentField $field): self
    {
        return match ($field) {
            SearchDocumentField::Title => self::TitleAnyToken,
            SearchDocumentField::Keywords => self::KeywordsAnyToken,
            SearchDocumentField::Excerpt => self::ExcerptAnyToken,
            SearchDocumentField::Content => self::ContentAnyToken,
        };
    }

    /** @return list<self> */
    public static function ordered(): array
    {
        // Existing callers use this list to build the configured tier scores.
        return array_slice(self::cases(), 0, 14);
    }

    public function precedence(): int
    {
        foreach (self::cases() as $position => $tier) {
            if ($tier === $this) {
                return $position;
            }
        }

        return PHP_INT_MAX;
    }
}
