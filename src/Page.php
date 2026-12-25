<?php

declare(strict_types=1);

namespace Yacooti;

/**
 * One page of a list. Going through it goes on to the pages after it, fetching
 * each when it's reached:
 *
 *     foreach ($client->invoices->list() as $invoice) {
 *         ...
 *     }
 *
 * For one page only, use `data`.
 *
 * @template-covariant T
 * @implements \IteratorAggregate<int, T>
 */
final class Page implements \IteratorAggregate
{
    /**
     * @internal
     * @param list<T> $data What's on this page.
     * @param string|null $next Send it as `after` for the page after this one. Null on the last.
     * @param \Closure(string): Page<T> $fetch
     */
    public function __construct(
        public readonly array $data,
        public readonly ?string $next,
        private readonly \Closure $fetch,
    ) {
    }

    /**
     * The page after this one, or null if this is the last.
     *
     * @return Page<T>|null
     */
    public function nextPage(): ?Page
    {
        return $this->next === null ? null : ($this->fetch)($this->next);
    }

    /** @return \Generator<int, T> */
    public function getIterator(): \Generator
    {
        for ($page = $this; $page !== null; $page = $page->nextPage()) {
            // Not `yield from`, which would count from 0 again on every page,
            // and iterator_to_array would then lose all but the last.
            foreach ($page->data as $one) {
                yield $one;
            }
        }
    }
}
