const notifButton = document.getElementById("notif-button");
const notifDropdown = document.getElementById("notif-dropdown");
const notifList = document.getElementById("notif-list");
const notifBadge = document.getElementById("notif-badge");

function escapeHtml(text) {
  const div = document.createElement("div");
  div.textContent = text ?? "";
  return div.innerHTML;
}

async function ngarkoNjoftimet() {
  const response = await fetch("/njoftimet");
  if (!response.ok) return;

  const njoftimet = await response.json();
  const teLexuara = njoftimet.filter((n) => !n.read_at);

  if (teLexuara.length > 0) {
    notifBadge.textContent = teLexuara.length;
    notifBadge.classList.remove("hidden");
  } else {
    notifBadge.classList.add("hidden");
  }

  if (njoftimet.length === 0) {
    notifList.innerHTML =
      '<div class="px-4 py-3 text-sm text-slate-500">Nuk ka njoftime.</div>';
    return;
  }

  notifList.innerHTML = njoftimet
    .map(
      (n) => `
        <a href="${n.url ?? "#"}" class="block border-b border-slate-100 px-4 py-3 text-sm hover:bg-slate-50 ${n.read_at ? "text-slate-400" : "text-slate-800 font-medium"}">
            ${escapeHtml(n.message)}
        </a>
    `,
    )
    .join("");
}

if (notifButton) {
  notifButton.addEventListener("click", () => {
    notifDropdown.classList.toggle("hidden");
  });

  document.addEventListener("click", (e) => {
    if (!notifButton.contains(e.target) && !notifDropdown.contains(e.target)) {
      notifDropdown.classList.add("hidden");
    }
  });

  ngarkoNjoftimet();
  setInterval(ngarkoNjoftimet, 30000);
}
