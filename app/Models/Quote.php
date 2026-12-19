<?php

namespace App\Models;

use App\Enums\Mood;
use Database\Factories\QuoteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['content', 'mood'])]
class Quote extends Model
{
    /** @use HasFactory<QuoteFactory> */
    use HasFactory;

    /**
     * How many days back "Top quotes this week" looks (FR-14).
     */
    public const int TOP_WINDOW_DAYS = 7;

    /**
     * How many quotes "Top quotes this week" shows (FR-14).
     */
    public const int TOP_LIMIT = 3;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mood' => Mood::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Users who marked this quote as "Inspired me".
     */
    public function inspiredBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'inspirations')->withTimestamps();
    }

    /**
     * Users who saved this quote to their collection.
     */
    public function savedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_quotes')->withTimestamps();
    }

    /**
     * Limit the quotes to one chapter; null means every chapter.
     */
    #[Scope]
    protected function inMood(Builder $query, ?Mood $mood): Builder
    {
        return $query->when($mood, fn (Builder $query) => $query->where('mood', $mood));
    }

    /**
     * Add what a page needs to render its actions: the inspiration count and,
     * for a logged-in reader, whether they already marked or saved the quote.
     */
    #[Scope]
    protected function withReaderState(Builder $query, ?User $reader): Builder
    {
        return $query
            ->withCount('inspiredBy')
            ->when($reader, fn (Builder $query) => $query
                ->withExists(['inspiredBy as inspired_by_me' => fn (Builder $marks) => $marks->where('inspirations.user_id', $reader->id)])
                ->withExists(['savedBy as saved_by_me' => fn (Builder $saves) => $saves->where('saved_quotes.user_id', $reader->id)]));
    }

    /**
     * The quotes that received the most "Inspired me" marks in the last 7 days,
     * best first; ties go to the newer quote. Quotes with no recent marks are left out.
     */
    #[Scope]
    protected function topThisWeek(Builder $query): Builder
    {
        $since = now()->subDays(self::TOP_WINDOW_DAYS);

        return $query
            ->whereHas('inspiredBy', fn (Builder $marks) => $marks->where('inspirations.created_at', '>=', $since))
            ->withCount(['inspiredBy as recent_inspirations_count' => fn (Builder $marks) => $marks->where('inspirations.created_at', '>=', $since)])
            ->orderByDesc('recent_inspirations_count')
            ->orderByDesc('id')
            ->limit(self::TOP_LIMIT);
    }
}
