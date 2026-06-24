const inputKerko = document.getElementById("kerko-issues");
const rezultatet = document.getElementById("rezultatet-kerkimit");
let debounceTimer;

function escapeHtml(text) {
  const div = document.createElement("div");
  div.textContent = text ?? "";
  return div.innerHTML;
}

inputKerko.addEventListener("input", () => {
  clearTimeout(debounceTimer);
  const term = inputKerko.value.trim();

  if (term.length === 0) {
    rezultatet.innerHTML = "";
    return;
  }

  debounceTimer = setTimeout(() => kryejKerkimin(term), 400);
});

async function kryejKerkimin(term) {
  const response = await fetch(`/issues/search?q=${encodeURIComponent(term)}`);
  const issues = await response.json();

  if (issues.length === 0) {
    rezultatet.innerHTML =
      '<div class="alert alert-warning">Nuk u gjet asnje issue.</div>';
    return;
  }

  const html = issues
    .map(
      (issue) => `
        <a href="${issue.url}" class="list-group-item list-group-item-action">
            <strong>${escapeHtml(issue.title)}</strong> - ${escapeHtml(issue.projekti)}
            <span class="badge bg-secondary">${issue.status}</span>
            <span class="badge bg-info">${issue.priority}</span>
        </a>
    `,
    )
    .join("");

  rezultatet.innerHTML = `<div class="list-group">${html}</div>`;
}
