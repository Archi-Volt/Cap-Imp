// SPDX-License-Identifier: AGPL-3.0-or-later
document.addEventListener('DOMContentLoaded', () => {
  initIaChat(window.iaServerUrl, window.SYMFONY_USERNAME, window.BASE_MESSAGE);
});

function initIaChat(iaServerUrl, symfonyUsername, baseMessage) {
  const chatbox = document.getElementById('chatbox');
  const questionInput = document.getElementById("question");
  const actionButtons = document.getElementById("actionButtons");

  let lastSuggestedIds = [];

  function appendMessage(text, sender) {
    const div = document.createElement('div');
    div.className = 'message ' + sender;
    const prefix = sender === 'user' ? window.translations.you : window.translations.assistant;
    div.textContent = prefix + ' ' + text;
    chatbox.appendChild(div);
    chatbox.scrollTop = chatbox.scrollHeight;
  }
  
  if (baseMessage) {
    ask(baseMessage);
  }

  async function ask(forceText = null) {
    const question = forceText || questionInput.value.trim();
    if (!question) return;

    appendMessage(question, "user");
    if (!forceText) questionInput.value = "";

    const payload = {
      question,
      user_id: symfonyUsername || "unknown-user"
    };

    try {
      const res = await fetch(`${iaServerUrl}/ask`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload)
      });

      if (!res.ok) {
        appendMessage(window.translations.request_error, "assistant");
        actionButtons.style.display = "none";
        return;
      }

      const data = await res.json();

      if (data.error) {
        appendMessage(data.error, "assistant");
        actionButtons.style.display = "none";
        return;
      }

      const assistantText = data.answer.trim();
      const suggested = data.suggested || [];
      const suggestedNames = suggested.map(p => p.name.trim());
      const aiLines = assistantText.split("\n").map(line => line.trim()).filter(Boolean);
      const isRedundant = aiLines.every(line => suggestedNames.includes(line));

      if (!isRedundant && assistantText !== '') {
        appendMessage(assistantText, "assistant");
      }

      if (suggested.length > 0) {
        actionButtons.style.display = "block";

        const suggestions = suggested.map(p => `• ${p.name} (ID: ${p.id})`).join("\n");
        appendMessage(window.translations.suggested_tables + "\n" + suggestions, "assistant");

        lastSuggestedIds = suggested.map(p => p.id);
      } else {
        actionButtons.style.display = "none";
        lastSuggestedIds = [];
      }
    } catch (err) {
      appendMessage(window.translations.request_error, "assistant");
      actionButtons.style.display = "none";
    }
  }

  questionInput.addEventListener("keypress", function (e) {
    if (e.key === "Enter") ask();
  });

  document.querySelector("button[data-action='ask']").addEventListener("click", () => ask());

  document.querySelector("button[data-action='continue']").addEventListener("click", () => {
    actionButtons.style.display = "none";
    ask(window.translations.tables_not_ok);
  });

  document.querySelector("button[data-action='finalize']").addEventListener("click", async () => {
    actionButtons.style.display = "none";

    if (lastSuggestedIds.length > 0) {
      localStorage.setItem('selectedProductIds', JSON.stringify(lastSuggestedIds));
      const idsParam = lastSuggestedIds.join(',');
      window.location.href = `/product?ids=${encodeURIComponent(idsParam)}`;
    }
  });
}