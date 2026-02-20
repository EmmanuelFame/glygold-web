{{-- GlyGold AI Widget (public, no login) --}}
<div
  id="gg-ai"
  class="fixed bottom-5 right-5 z-50"
  data-admin-email="{{ config("glygold_ai.admin_email", "admin@glygold.local") }}"
  data-auth="@auth 1 @else 0 @endauth"
  data-first-plan-url="@auth {{ optional(\App\Models\Plan::query()->orderBy("sort_order")->orderBy("id")->first())->slug ? route("order.create", ["plan" => optional(\App\Models\Plan::query()->orderBy("sort_order")->orderBy("id")->first())->slug]) : "/pricing" }} @else /login @endauth"
>
  <button
    id="gg-ai-btn"
    type="button"
    class="group flex items-center gap-3 rounded-full border border-white/10 bg-slate-900/80 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-black/40 backdrop-blur hover:bg-slate-900 focus:outline-none"
    aria-expanded="false"
    aria-controls="gg-ai-panel"
  >
    <span class="relative grid h-9 w-9 place-items-center rounded-full bg-gradient-to-br from-amber-300/20 to-cyan-400/20 ring-1 ring-white/10">
      <span class="absolute inset-0 rounded-full blur-md bg-gradient-to-br from-amber-400/10 to-cyan-400/10 opacity-0 group-hover:opacity-100 transition-opacity"></span>
      <svg class="relative h-5 w-5 text-amber-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.77 9.77 0 0 1-3-.46L3 20l1.2-3.6A7.6 7.6 0 0 1 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
      </svg>
    </span>

    <span class="leading-tight">
      <span class="block text-white">Ask GlyGold AI</span>
      <span class="block text-xs font-normal text-slate-300">Sales + support - instant</span>
    </span>

    <span class="ml-1 hidden sm:inline-flex items-center rounded-full border border-white/10 bg-white/5 px-2 py-1 text-xs text-slate-200">
      Online
    </span>
  </button>

  <div
    id="gg-ai-panel"
    class="mt-3 hidden w-[min(92vw,420px)] overflow-hidden rounded-2xl border border-white/10 bg-slate-950/90 shadow-2xl shadow-black/60 backdrop-blur"
    role="dialog"
    aria-modal="false"
    aria-label="GlyGold AI chat"
  >
    <div class="flex items-center justify-between gap-3 border-b border-white/10 bg-white/5 px-4 py-3">
      <div class="flex items-center gap-3">
        <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-amber-300/15 to-cyan-400/15 ring-1 ring-white/10 grid place-items-center">
          <span class="text-xs font-bold text-amber-200">GG</span>
        </div>
        <div>
          <p class="text-sm font-semibold text-white">GlyGold AI</p>
          <p class="text-xs text-slate-400">Ask about plans, packs, ordering, payments</p>
        </div>
      </div>

      <button
        id="gg-ai-close"
        type="button"
        class="rounded-lg border border-white/10 bg-white/5 px-2 py-1 text-xs text-slate-200 hover:bg-white/10"
        aria-label="Close"
      >
        Esc
      </button>
    </div>

    <div id="gg-ai-messages" class="max-h-[52vh] space-y-3 overflow-auto px-4 py-4 text-sm">
      <div class="rounded-xl border border-white/10 bg-white/5 p-3 text-slate-200">
        <p class="font-semibold text-white">Hi</p>
        <p class="mt-1 text-slate-300">
          I am GlyGold AI. Ask me what GlyGold is, what packs/themes mean, or how ordering and payment works.
        </p>
      </div>
    </div>

    <div class="border-t border-white/10 bg-white/5 px-4 py-3">
      <div id="gg-ai-typing" class="mb-2 hidden text-xs text-slate-400">
        <span class="inline-flex items-center gap-2">
          <span class="inline-flex gap-1">
            <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-slate-500 [animation-delay:-0.2s]"></span>
            <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-slate-500 [animation-delay:-0.1s]"></span>
            <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-slate-500"></span>
          </span>
          Thinking...
        </span>
      </div>

      <form id="gg-ai-form" class="flex items-end gap-2">
        <div class="flex-1">
          <label class="sr-only" for="gg-ai-input">Message</label>
          <textarea
            id="gg-ai-input"
            rows="1"
            placeholder="Ask about GlyGold..."
            class="max-h-28 w-full resize-none rounded-xl border border-white/10 bg-slate-950/60 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none"
          ></textarea>
          <p class="mt-1 text-[11px] text-slate-500">
            Public assistant. No private data. Out-of-scope questions are redirected.
          </p>
        </div>

        <button
          id="gg-ai-send"
          type="submit"
          class="rounded-xl bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-400 disabled:opacity-50"
        >
          Send
        </button>
      </form>

      <div id="gg-ai-ctas" class="mt-3 hidden flex-wrap gap-2"></div>
    </div>
  </div>
</div>

