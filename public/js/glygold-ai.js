(async function () {
  const btn = document.getElementById("gg-ai-fab");
  const panel = document.getElementById("gg-ai-panel");
  const closeBtn = document.getElementById("gg-ai-close");
  const form = document.getElementById("gg-ai-form");
  const input = document.getElementById("gg-ai-input");
  const log = document.getElementById("gg-ai-log");
  const ctas = document.getElementById("gg-ai-ctas");

  if (!btn || !panel || !form || !input || !log || !ctas) return;

  const isAuthed = !!(window.__GLYGOLD_AUTH);

  function addMsg(side, text) {
    const wrap = document.createElement("div");
    wrap.className = side === "me"
      ? "ml-auto max-w-[85%] rounded-2xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-slate-100"
      : "mr-auto max-w-[85%] rounded-2xl border border-white/10 bg-slate-900/60 px-3 py-2 text-sm text-slate-100";
    wrap.textContent = text;
    log.appendChild(wrap);
    log.scrollTop = log.scrollHeight;
  }

  function setCtas(suggestedNext) {
    ctas.innerHTML = "";

    const mk = (label, href) => {
      const a = document.createElement("a");
      a.href = href;
      a.className = "inline-flex items-center justify-center rounded-lg border border-white/15 px-3 py-2 text-xs font-semibold text-slate-100 hover:bg-white/10";
      a.textContent = label;
      return a;
    };

    if (suggestedNext === "pricing") {
      ctas.appendChild(mk("Go to pricing", "/pricing"));
    }

    if (suggestedNext === "order") {
      if (isAuthed) {
        ctas.appendChild(mk("Start order", "/pricing"));
      } else {
        ctas.appendChild(mk("Login to start order", "/login"));
      }
    }

    if (suggestedNext === "contact_admin") {
      ctas.appendChild(mk("Contact admin", "/contact"));
    }

    if (!ctas.childElementCount) {
      ctas.appendChild(mk("Pricing", "/pricing"));
      ctas.appendChild(mk("Contact", "/contact"));
    }
  }

  function open() { panel.classList.remove("hidden"); }
  function close() { panel.classList.add("hidden"); }

  btn.addEventListener("click", open);
  if (closeBtn) closeBtn.addEventListener("click", close);

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const msg = (input.value || "").trim();
    if (!msg) return;

    addMsg("me", msg);
    input.value = "";

    addMsg("ai", "Typing...");

    try {
      const res = await fetch("/api/ai/chat", {
        method: "POST",
        headers: { "Accept": "application/json", "Content-Type": "application/json" },
        body: JSON.stringify({ message: msg })
      });
      const json = await res.json();

      log.removeChild(log.lastChild);

      if (!json || json.ok !== true) {
        addMsg("ai", "Sorry - AI is unavailable right now. Please use Contact.");
        setCtas("contact_admin");
        return;
      }

      const reply = json.reply || {};
      const answer = typeof reply.answer === "string" ? reply.answer : "I can help with GlyGold questions.";
      const next = typeof reply.suggested_next === "string" ? reply.suggested_next : "none";

      addMsg("ai", answer);
      setCtas(next);
    } catch (_) {
      log.removeChild(log.lastChild);
      addMsg("ai", "Sorry - AI is unavailable right now. Please use Contact.");
      setCtas("contact_admin");
    }
  });

  setCtas("none");
})();
