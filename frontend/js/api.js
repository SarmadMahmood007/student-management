// Base URL — XAMPP default port is 80, so no port needed
const API_BASE = "http://localhost/student-management/backend";

function showToast(msg, type = "success") {
  const t = document.getElementById("toast");
  if (!t) return;
  t.textContent = (type === "success" ? "✓  " : "✕  ") + msg;
  t.className = "show " + type;
  clearTimeout(t._timer);
  t._timer = setTimeout(() => (t.className = ""), 3200);
}

async function apiFetch(endpoint, method = "GET", body = null) {
  const opts = {
    method,
    headers: { "Content-Type": "application/json" },
  };
  if (body) opts.body = JSON.stringify(body);
  const res  = await fetch(API_BASE + endpoint, opts);
  const data = await res.json();
  return data;
}