const issueId = window.ISSUE_ID;
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

function escapeHtml(text) {
  const div = document.createElement("div");
  div.textContent = text ?? "";
  return div.innerHTML;
}

const formaShtoTag = document.getElementById("forma-shto-tag");
if (formaShtoTag) {
  formaShtoTag.addEventListener("submit", async (e) => {
    e.preventDefault();
    const tagId = document.getElementById("zgjedh-tag").value;
    if (!tagId) return;

    const response = await fetch(`/admin/issues/${issueId}/tags`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": csrfToken,
      },
      body: JSON.stringify({ tag_id: tagId }),
    });

    const data = await response.json();
    rifreskoTags(data.tags);
  });
}

const listaTags = document.getElementById("lista-tags");
if (listaTags) {
  listaTags.addEventListener("click", async (e) => {
    if (!e.target.classList.contains("fshi-tag")) return;
    const tagId = e.target.dataset.tagId;

    const response = await fetch(`/admin/issues/${issueId}/tags/${tagId}`, {
      method: "DELETE",
      headers: { "X-CSRF-TOKEN": csrfToken },
    });

    const data = await response.json();
    rifreskoTags(data.tags);
  });
}

function rifreskoTags(tags) {
  const lista = document.getElementById("lista-tags");
  if (!lista) return;
  lista.innerHTML = tags
    .map(
      (tag) => `
        <span class="flex items-center gap-1 rounded-full px-3 py-1 text-xs text-white" style="background-color: ${tag.color ?? "#999"}">
            ${escapeHtml(tag.name)}
            <button type="button" class="fshi-tag" data-tag-id="${tag.id}">×</button>
        </span>
    `,
    )
    .join("");
}

const formaShtoAnetar = document.getElementById("forma-shto-anetar");
if (formaShtoAnetar) {
  formaShtoAnetar.addEventListener("submit", async (e) => {
    e.preventDefault();
    const userId = document.getElementById("zgjedh-anetar").value;
    if (!userId) return;

    const response = await fetch(`/admin/issues/${issueId}/anetaret`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": csrfToken,
      },
      body: JSON.stringify({ user_id: userId }),
    });

    const data = await response.json();
    rifreskoAnetaret(data.anetaret);
  });
}

const listaAnetare = document.getElementById("lista-anetare");
if (listaAnetare) {
  listaAnetare.addEventListener("click", async (e) => {
    if (!e.target.classList.contains("fshi-anetar")) return;
    const userId = e.target.dataset.userId;

    const response = await fetch(
      `/admin/issues/${issueId}/anetaret/${userId}`,
      {
        method: "DELETE",
        headers: { "X-CSRF-TOKEN": csrfToken },
      },
    );

    const data = await response.json();
    rifreskoAnetaret(data.anetaret);
  });
}

function rifreskoAnetaret(anetaret) {
  const lista = document.getElementById("lista-anetare");
  if (!lista) return;
  lista.innerHTML = anetaret
    .map(
      (user) => `
        <li class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-sm">
            ${escapeHtml(user.name)}
            <button type="button" class="fshi-anetar text-red-600 hover:underline text-xs" data-user-id="${user.id}">Hiq</button>
        </li>
    `,
    )
    .join("");
}

let faqjaTjeter = 1;

async function ngarkoKomentet(faqe = 1) {
  const response = await fetch(`/issues/${issueId}/komentet?page=${faqe}`);
  const data = await response.json();

  const lista = document.getElementById("lista-komentet");

  data.data.forEach((komenti) => {
    lista.insertAdjacentHTML("beforeend", krijoKomentinHtml(komenti));
  });

  faqjaTjeter = data.next_page_url ? faqe + 1 : null;
  document.getElementById("ngarko-me-shume").style.display = faqjaTjeter
    ? "inline-block"
    : "none";
}

function krijoKomentinHtml(komenti) {
  return `
        <div class="rounded-lg bg-slate-50 px-4 py-3">
            <p class="text-sm font-semibold text-slate-800">${escapeHtml(komenti.author_name)}</p>
            <p class="mt-1 text-sm text-slate-600">${escapeHtml(komenti.body)}</p>
        </div>
    `;
}

document.getElementById("ngarko-me-shume").addEventListener("click", () => {
  if (faqjaTjeter) ngarkoKomentet(faqjaTjeter);
});

document
  .getElementById("forma-koment")
  .addEventListener("submit", async (e) => {
    e.preventDefault();

    document.getElementById("gabim-autori").textContent = "";
    document.getElementById("gabim-teksti").textContent = "";

    const autori = document.getElementById("autori").value;
    const teksti = document.getElementById("teksti-komentit").value;

    const response = await fetch(`/issues/${issueId}/komentet`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": csrfToken,
      },
      body: JSON.stringify({ author_name: autori, body: teksti }),
    });

    if (response.status === 422) {
      const errors = (await response.json()).errors;
      if (errors.author_name)
        document.getElementById("gabim-autori").textContent =
          errors.author_name[0];
      if (errors.body)
        document.getElementById("gabim-teksti").textContent = errors.body[0];
      return;
    }

    const komenti = await response.json();
    document
      .getElementById("lista-komentet")
      .insertAdjacentHTML("afterbegin", krijoKomentinHtml(komenti));
    document.getElementById("forma-koment").reset();
  });

ngarkoKomentet();
