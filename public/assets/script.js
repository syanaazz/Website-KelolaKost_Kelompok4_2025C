// Interaksi antarmuka. Seluruh perubahan data tetap diperiksa di server.
const one = (s) => document.querySelector(s);
const all = (s) => [...document.querySelectorAll(s)];
// Login dan navigasi
if (one("#show")) {
  const btn = one("#show"),
    input = one("[name=password]");
  input.parentElement.append(btn);
  btn.onclick = () => {
    input.type = input.type === "text" ? "password" : "text";
    btn.innerHTML =
      input.type === "password" ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
    btn.setAttribute(
      "aria-label",
      input.type === "password" ? "Tampilkan password" : "Sembunyikan password",
    );
  };
}
if (one("#fold")) one("#fold").onclick = () => document.body.classList.toggle("folded");
if (one("#grid")) {
  for (const button of all(".modes button")) {
    button.onclick = () => {
      one(".rooms").classList.toggle("gridmode", button.id === "grid");
      all(".modes button").forEach((b) =>
        b.setAttribute("aria-pressed", b === button ? "true" : "false"),
      );
    };
  }
}
const alertBox = one(".alert");
if (alertBox) {
  alertBox.onclick = () => alertBox.remove();
  if (alertBox.classList.contains("alert-success")) setTimeout(() => alertBox.remove(), 4400);
}
for (const btn of all("#menu,#shade")) btn.onclick = () => document.body.classList.toggle("expanded");
for (const btn of all("[data-open]"))
  btn.onclick = () => document.getElementById(btn.dataset.open).showModal();
for (const btn of all("[data-close]")) btn.onclick = () => btn.closest("dialog").close();
for (const f of all("form[data-confirm]"))
  f.onsubmit = (e) => {
    if (!f.dataset.confirm) return;
    e.preventDefault();
    const box = one("#confirmBox");
    box.querySelector("p").textContent = f.dataset.confirm;
    one("#agree").onclick = () => {
      box.close();
      f.submit();
    };
    one("#cancel").onclick = () => box.close();
    box.showModal();
  };
for (const input of all("input[type=file]"))
  input.onchange = () => {
    input.parentElement.querySelector("img")?.remove();
    if (input.files[0]) {
      const img = new Image();
      img.src = URL.createObjectURL(input.files[0]);
      img.className = "proof";
      img.onload = () => URL.revokeObjectURL(img.src);
      input.after(img);
    }
  };
if (one("[data-prices]")) {
  const select = one("[data-prices]");
  select.onchange = () =>
    (one("[name=jumlah_tagihan]").value = JSON.parse(select.dataset.prices)[select.value] ?? "");
  one("[name=periode]").onchange = (e) =>
    (one("[name=tanggal_jatuh_tempo]").value = e.target.value + "-10");
}
if (new URLSearchParams(location.search).has("baru")) one("#edit0")?.showModal();
if (one("#print")) one("#print").onclick = () => window.print();
if (one(".listing")) {
  const search = one("input[type=search]"),
    filters = all("[data-filter]"),
    rows = all("tbody tr");
  let page = 0;
  function render() {
    const matches = rows.filter(
      (row) =>
        [...row.querySelectorAll("[data-key]")].some((cell) =>
          cell.textContent.toLowerCase().includes(search.value.trim().toLowerCase()),
        ) &&
        filters.every(
          (f) =>
            !f.value ||
            row.querySelector('[data-key="' + f.dataset.filter + '"]').dataset.value === f.value,
        ),
    );
    rows.forEach((row) => (row.hidden = true));
    matches.slice(page * 8, page * 8 + 8).forEach((row) => (row.hidden = false));
    one("#prev").disabled = page === 0;
    one("#next").disabled = (page + 1) * 8 >= matches.length;
    one("#empty").hidden = !!matches.length;
    one(".pager span").textContent = matches.length
      ? page * 8 + 1 + "–" + Math.min(matches.length, page * 8 + 8) + " dari " + matches.length + " data"
      : "0 data";
  }
  for (const el of [search, ...filters])
    el.oninput = () => {
      page = 0;
      render();
    };
  one("#prev").onclick = () => {
    page--;
    render();
  };
  one("#next").onclick = () => {
    page++;
    render();
  };
  render();
}
