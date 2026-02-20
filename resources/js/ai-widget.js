(function () {
  const root = document.getElementById("gg-ai");
  if (!root) return;

  const btn = document.getElementById("gg-ai-btn");
  const panel = document.getElementById("gg-ai-panel");
  const closeBtn = document.getElementById("gg-ai-close");
  const form = document.getElementById("gg-ai-form");
  const input = document.getElementById("gg-ai-input");
  const sendBtn = document.getElementById("gg-ai-send");
  const messages = document.getElementById("gg-ai-messages");
  const typing = document.getElementById("gg-ai-typing");
  const ctas = document.getElementById("gg-ai-ctas");
  const adminEmail = root.getAttribute("data-admin-email") || "admin@glygold.local";
  const isAuthed = (root.getAttribute("data-auth") || "0") === "1";
  const firstPlanUrl = root.getAttribute("data-first-plan-url") || (isAuthed ? "/pricing" : "/login");

  function open() {
    panel.classList.remove("hidden");
    btn.setAttribute("aria-expanded", "true");
    input.focus();
    scrollToBottom();
  }

  function close() {
    panel.classList.add("hidden");
    btn.setAttribute("aria-expanded", "false");
  }

  function toggle() {
    if (panel.classList.contains("hidden")) open();
    else close();
  }

  function scrollToBottom() {
    messages.scrollTop = messages.scrollHeight;
  }

  function escapeHtml(s) {
    return String(s)
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;");
  }

  function addBubble(role, text) {
    const wrap = document.createElement("div");
    const isUser = role === "user";

    wrap.className = isUser ? "flex justify-end" : "flex justify-start";

    const bubble = document.createElement("div");
    bubble.className = isUser
      ? "max-w-[85%] rounded-2xl bg-cyan-500/15 border border-cyan-300/20 p-3 text-slate-100"
      : "max-w-[85%] rounded-2xl bg-white/5 border border-white/10 p-3 text-slate-200";

    bubble.innerHTML = '<div class="whitespace-pre-line">' + escapeHtml(text) + "</div>";

    wrap.appendChild(bubble);
    messages.appendChild(wrap);
    scrollToBottom();
  }

  function setTyping(on) {
    typing.classList.toggle("hidden", !on);
  }

  function clearCtas() {
    ctas.innerHTML = "";
    ctas.classList.add("hidden");
  }

  function addCta(label, href, style) {
    const a = document.createElement("a");
    a.href = href;
    a.target = "_blank";
    a.rel = "noopener noreferrer";
    a.className =
      "inline-flex items-center rounded-lg border px-3 py-2 text-xs font-semibold transition " +
      (style === "primary"
        ? "border-cyan-300/30 bg-cyan-500/15 text-cyan-100 hover:bg-cyan-500/25"
        : "border-white/10 bg-white/5 text-slate-200 hover:bg-white/10");
    a.textContent = label;
    ctas.appendChild(a);
    ctas.classList.remove("hidden");
  }

  function renderCtas(suggestedNext) {
    clearCtas();
    addCta("Contact admin", "mailto:" + adminEmail, "secondary");

    if (suggestedNext === "pricing") {
      addCta("View pricing", "/pricing", "primary");
    } else if (suggestedNext === "order") {
      if (isAuthed) {
        addCta("Start an order", firstPlanUrl, "primary");
      } else {
        addCta("Login to start order", "/login", "primary");
      }
    } else if (suggestedNext === "docs") {
      addCta("Read docs", "/docs", "primary");
    }
  }

  async function sendMessage(text) {
    setTyping(true);
    sendBtn.disabled = true;

    try {
      const res = await fetch("/api/ai/chat", {
        method: "POST",
        headers: {
          Accept: "application/json",
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ message: text }),
      });

      const data = await res.json();

      if (!data || data.ok !== true) {
        const msg = data && data.error ? data.error : "Sorry - AI is unavailable right now. Contact admin: " + adminEmail;
        addBubble("assistant", msg);
        renderCtas("contact_admin");
        return;
      }

      const reply = data.reply || {};
      const answer = reply.answer || "I am not sure. Please check Pricing or contact admin.";
      const suggested = reply.suggested_next || "none";

      addBubble("assistant", answer);
      renderCtas(suggested);
    } catch (_) {
      addBubble("assistant", "Network error. Contact admin: " + adminEmail);
      renderCtas("contact");
    } finally {
      setTyping(false);
      sendBtn.disabled = false;
    }
  }

  function autoGrow() {
    input.style.height = "auto";
    input.style.height = Math.min(input.scrollHeight, 112) + "px";
  }

  btn.addEventListener("click", toggle);
  closeBtn.addEventListener("click", close);

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") close();
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "k") {
      e.preventDefault();
      open();
    }
  });

  input.addEventListener("input", autoGrow);

  input.addEventListener("keydown", (e) => {
    if (e.key === "Enter" && !e.shiftKey) {
      e.preventDefault();
      form.requestSubmit();
    }
  });

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const text = (input.value || "").trim();
    if (!text) return;

    clearCtas();
    addBubble("user", text);
    input.value = "";
    autoGrow();

    await sendMessage(text);
  });
})();


