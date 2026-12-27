(() => {
  "use strict";

  const K = {
    users: "physioassist_users_v1",
    profile: "physioassist_profile_v1",
    bookings: "physioassist_bookings_v1",
    current: "physioassist_current",
    remember: "physioassist_remembered_email",
  };

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

  const read = (k, d) => {
    try {
      return JSON.parse(localStorage.getItem(k)) ?? d;
    } catch {
      return d;
    }
  };

  const write = (k, v) => localStorage.setItem(k, JSON.stringify(v));

  const api = async (action, payload = {}) => {
    const r = await fetch(`api.php?action=${encodeURIComponent(action)}`, {
      method: action === "me" ? "GET" : "POST",
      headers: { "Content-Type": "application/json" },
      credentials: "same-origin",
      body: action === "me" ? undefined : JSON.stringify(payload),
    });
    const d = await r.json();
    if (!r.ok || !d.ok) throw new Error(d.message || "Request failed.");
    return d;
  };

  const current = () => {
    try {
      return (
        JSON.parse(sessionStorage.getItem(K.current)) ||
        JSON.parse(localStorage.getItem(K.current)) ||
        null
      );
    } catch {
      return null;
    }
  };

  const emailNorm = (s) => String(s || "").trim().toLowerCase();
  const validEmail = (s) => /^[^\s@]+@(student\.)?utem\.edu\.my$/i.test(s);

  const esc = (s) =>
    String(s ?? "").replace(/[&<>"']/g, (c) => ({
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#39;",
    }[c]));

  const fmtDate = (d) =>
    new Intl.DateTimeFormat("en-MY", {
      day: "2-digit",
      month: "short",
      year: "numeric",
    }).format(new Date(`${d}T12:00:00`));

  const today = () => {
    const d = new Date();
    return [
      d.getFullYear(),
      String(d.getMonth() + 1).padStart(2, "0"),
      String(d.getDate()).padStart(2, "0"),
    ].join("-");
  };

  function toast(msg) {
    let el = $("#pa-toast");
    if (!el) {
      el = document.createElement("div");
      el.id = "pa-toast";
      el.className =
        "fixed bottom-5 right-5 z-[99999] max-w-sm rounded-xl bg-[#142b45] text-white px-5 py-3 shadow-xl text-sm";
      document.body.append(el);
    }
    el.textContent = msg;
    el.classList.remove("hidden");
    clearTimeout(window.__paToastTimer);
    window.__paToastTimer = setTimeout(() => el.classList.add("hidden"), 3500);
  }

  function go(file) {
    location.href = file;
  }

  function setCurrent(user, remember) {
    const safe = {
      name: user.name,
      email: user.email,
      matric: user.matric,
      faculty: user.faculty,
      phone: user.phone || "",
      program: user.program || "",
      avatar_path: user.avatar_path || "",
      avatar_url: user.avatar_url || user.avatar_path || "",
    };
    sessionStorage.removeItem(K.current);
    localStorage.removeItem(K.current);
    (remember ? localStorage : sessionStorage).setItem(
      K.current,
      JSON.stringify(safe)
    );
    write(K.profile, safe);
  }

  function getBookings() {
    return read(K.bookings, []);
  }

  function saveBookings(a) {
    write(K.bookings, a);
  }

  function currentBookings() {
    const u = current();
    return getBookings().filter(
      (x) => emailNorm(x.email) === emailNorm(u?.email)
    );
  }

  function setBookingsForUser(items) {
    const u = current();
    const others = getBookings().filter(
      (x) => emailNorm(x.email) !== emailNorm(u?.email)
    );
    saveBookings([...others, ...items]);
  }

  function showModal(title, body, actions = []) {
    let modal = $("#pa-modal");
    if (!modal) {
      modal = document.createElement("div");
      modal.id = "pa-modal";
      modal.className =
        "fixed inset-0 z-[99998] hidden items-center justify-center bg-[#0b1d30]/60 p-4";
      modal.innerHTML =
        '<div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl overflow-hidden">' +
        '<div class="flex items-center justify-between border-b px-6 py-4">' +
        '<h2 id="pa-modal-title" class="text-lg font-bold text-[#142b45]"></h2>' +
        '<button type="button" id="pa-modal-close" class="rounded-lg px-3 py-1 text-xl text-slate-500 hover:bg-slate-100" aria-label="Close">×</button>' +
        "</div>" +
        '<div id="pa-modal-body" class="px-6 py-5 text-sm text-slate-700"></div>' +
        '<div id="pa-modal-actions" class="flex flex-wrap justify-end gap-2 border-t px-6 py-4"></div>' +
        "</div>";
      document.body.append(modal);
      $("#pa-modal-close", modal).onclick = () => hideModal();
      modal.addEventListener("click", (e) => {
        if (e.target === modal) hideModal();
      });
    }

    $("#pa-modal-title").textContent = title;
    $("#pa-modal-body").innerHTML = body;

    const box = $("#pa-modal-actions");
    box.innerHTML = "";

    const resolvedActions = actions.length
      ? actions
      : [
          {
            label: "Close",
            className: "px-5 py-2 rounded-lg bg-[#142b45] text-white",
            fn: hideModal,
          },
        ];

    resolvedActions.forEach((a) => {
      const b = document.createElement("button");
      b.type = "button";
      b.textContent = a.label;
      b.className = a.className || "px-5 py-2 rounded-lg bg-[#142b45] text-white";
      b.onclick = a.fn;
      box.append(b);
    });

    modal.classList.remove("hidden");
    modal.classList.add("flex");
  }

  function hideModal() {
    const m = $("#pa-modal");
    if (m) {
      m.classList.add("hidden");
      m.classList.remove("flex");
    }
  }

  function updateIdentity() {
    const u = current() || read(K.profile, null);
    if (!u) return;

    const name = u.name || "UTeM Student";
    const mat = u.matric || "";
    const faculty = u.faculty || "";

    $$("body *").forEach((el) => {
      if (el.children.length === 0) {
        const t = el.textContent.trim();
        if (
          [
            "Ahmad Danial bin Razak",
            "Ahmad Danial",
            "Danial",
            "Naim Anwar",
            "Naim",
            "Shakthi",
          ].includes(t)
        ) {
          el.textContent = name;
        } else if (t === "B032110045" || t === "B032110294") {
          el.textContent = mat || t;
        } else if (t === "FTMK" && faculty) {
          el.textContent = faculty.replace(
            /^Fakulti Teknologi Maklumat dan Komunikasi\s*\((.*?)\)$/i,
            "$1"
          );
        }
      }
    });

    const initials = name
      .split(/\s+/)
      .filter(Boolean)
      .slice(0, 2)
      .map((x) => x[0].toUpperCase())
      .join("");

    $$("div.rounded-full").forEach((el) => {
      if (["NA", "AD"].includes(el.textContent.trim())) el.textContent = initials;
    });

    const topName = $$("header span,header p").find((e) =>
      /Ahmad Danial|Danial|Naim Anwar|Shakthi/.test(e.textContent)
    );
    if (topName) topName.textContent = name;

    const matricLine = $$("header span").find((e) =>
      /Matric No:/i.test(e.textContent)
    );
    if (matricLine) {
      matricLine.textContent = `Matric No: ${mat} • Faculty of ${faculty.replace(
        /^Fakulti Teknologi Maklumat dan Komunikasi\s*\((.*?)\)$/i,
        "$1"
      )}`;
    }

    const welcome = $$("h1").find((e) => /Welcome Back,/i.test(e.textContent));
    if (welcome) welcome.innerHTML = `Welcome Back, ${esc(name)}! 👋`;

    const avatarImages = $$('[data-profile-avatar]');
    avatarImages.forEach((img) => {
      if (u.avatar_url || u.avatar_path) {
        img.src = u.avatar_url || u.avatar_path;
        img.classList.remove("hidden");
      }
    });
    const profileName = $("[data-profile-name]");
    if (profileName) profileName.textContent = name;
    const profileMatric = $("[data-profile-matric]");
    if (profileMatric) profileMatric.textContent = mat;

    const profileForm = $("#profile-form");
    if (profileForm) {
      const profileFields = {
        fullName: name,
        studentId: mat,
        email: u.email,
        faculty: u.faculty,
        phone: u.phone || "",
        program: u.program || "",
      };
      Object.entries(profileFields).forEach(([id, v]) => {
        const e = $(`#${id}`, profileForm);
        if (e && v !== undefined && document.activeElement !== e) e.value = v;
      });
    }

    const bookingForm = $("form");
    if (/book\s*appointment/i.test(document.title) && bookingForm) {
      const fields = $$("input[type=text]", bookingForm);
      if (fields[0]) fields[0].value = name;
      if (fields[1]) {
        fields[1].value = `${mat} | ${faculty.replace(
          /^Fakulti Teknologi Maklumat dan Komunikasi\s*\((.*?)\)$/i,
          "$1"
        )}`;
      }
    }
  }

  function initClock() {
    const d = new Date();
    const label = new Intl.DateTimeFormat("en-MY", {
      weekday: "long",
      day: "numeric",
      month: "long",
      year: "numeric",
    }).format(d);

    const dateEl = $$("span").find((e) =>
      /^(Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday),\s+\d{1,2}\s+\w+\s+\d{4}$/.test(
        e.textContent.trim()
      )
    );
    if (dateEl) dateEl.textContent = label;

    const dateInput = $('input[type="date"]');
    if (dateInput) {
      dateInput.min = today();
      if (!dateInput.value || dateInput.value < today()) dateInput.value = today();
    }
  }

  function initLogin() {
    const form = $("#loginForm");
    if (!form) return;

    form.removeAttribute("onsubmit");
    const remembered = localStorage.getItem(K.remember);
    if (remembered) {
      $("#studentId").value = remembered;
      $("#rememberMe").checked = true;
    }

    const toggle = $("#toggle-password");
    if (toggle) {
      toggle.addEventListener("click", () => {
        const p = $("#password");
        if (p) {
          p.type = p.type === "password" ? "text" : "password";
          toggle.textContent = p.type === "password" ? "visibility" : "visibility_off";
        }
      });
    }

    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      const credential = emailNorm($("#studentId")?.value);
      const password = $("#password")?.value || "";
      try {
        const result = await api("login", { credential, password });
        const user = result.user;
        const remember = !!$("#rememberMe")?.checked;
        if (remember) localStorage.setItem(K.remember, user.email);
        else localStorage.removeItem(K.remember);
        setCurrent(user, remember);
        toast("Login successful. Welcome to PHYSIO ASSIST!");
        setTimeout(() => go("Studentdashboard.php"), 250);
      } catch (err) {
        toast(err.message);
      }
    });

    const signup = $$("a").find((a) => /sign up here/i.test(a.textContent));
    if (signup) signup.href = "Signup.php";

    const forgot = $$("a").find((a) => /forgot password/i.test(a.textContent));
    if (forgot) {
      forgot.addEventListener("click", (e) => {
        e.preventDefault();
        showModal(
          "Password assistance",
          "A secure password reset requires verified email. Please contact the project administrator for this demo.",
          [{ label: "Close", fn: hideModal }]
        );
      });
    }
  }

  function initSignup() {
    const form = $("#signupForm");
    if (!form) return;

    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      const name = $("#fullName")?.value.trim();
      const matric = $("#matric")?.value.trim();
      const faculty = $("#faculty")?.value.trim();
      const email = emailNorm($("#signupEmail")?.value);
      const password = $("#signupPassword")?.value || "";
      const confirm = $("#confirmPassword")?.value || "";
      const msg = $("#signupMessage");

      const fail = (t) => {
        if (msg) {
          msg.textContent = t;
          msg.className = "text-sm text-center text-red-600";
        } else {
          toast(t);
        }
      };

      if (!name || !matric || !faculty) {
        return fail("Please complete your name, matric number and faculty.");
      }
      if (!validEmail(email)) return fail("Use your UTeM email address.");
      if (password.length < 8) {
        return fail("Password must contain at least 8 characters.");
      }
      if (password !== confirm) return fail("Passwords do not match.");

      try {
        await api("register", { name, matric, faculty, email, password });
        if (msg) {
          msg.textContent = "Account created successfully! Redirecting to login…";
          msg.className = "text-sm text-center text-green-700";
        }
        setTimeout(() => go("Loginpage.php"), 700);
      } catch (err) {
        fail(err.message);
      }
    });
  }

  function initBooking() {
    const form = $("form");
    if (!form || !/book\s*appointment/i.test(document.title)) return;
    const u = current();
    if (!u) return;

    const date = $('input[type="date"]', form);
    if (date) {
      date.min = today();
      if (!date.value || date.value < today()) date.value = today();
    }

    const reason = $("#appointment-reason");
    if (reason) reason.value = "";
    const notes = $("#medical-history");
    if (notes) notes.value = "";

    const slotInputs = $$('input[name="time_slot"]', form);
    const refreshTimeSlots = () => {
      slotInputs.forEach((input) => {
        const card = input.closest("label");
        if (!card) return;
        const selected = input.checked;
        card.classList.toggle("bg-primary", selected);
        card.classList.toggle("text-white", selected);
        card.classList.toggle("border-2", selected);
        card.classList.toggle("border-primary", selected);
        card.classList.toggle("shadow-sm", selected);
        card.classList.toggle("bg-surface-container-lowest", !selected);
        card.classList.toggle("border-outline-variant", !selected);

        const title = card.querySelector("span.font-label-md");
        if (title) {
          title.classList.toggle("text-white", selected);
          title.classList.toggle("text-secondary", !selected);
        }

        const status = card.querySelector("span.font-body-sm");
        if (status) {
          status.textContent = selected
            ? "Selected Slot"
            : status.dataset.availableText || status.textContent;
          status.classList.toggle("text-[#ffdf94]", selected);
          status.classList.toggle("font-medium", selected);
          status.classList.toggle("text-on-surface-variant", !selected);
          if (!status.dataset.availableText && !selected) {
            status.dataset.availableText = status.textContent;
          }
        }
        card.setAttribute("aria-checked", selected ? "true" : "false");
      });
    };

    slotInputs.forEach((input) => {
      const card = input.closest("label");
      if (card) {
        const status = card.querySelector("span.font-body-sm");
        if (
          status &&
          !status.dataset.availableText &&
          status.textContent.trim() !== "Selected Slot"
        ) {
          status.dataset.availableText = status.textContent.trim();
        }
        card.addEventListener("click", () => {
          input.checked = true;
          input.dispatchEvent(new Event("change", { bubbles: true }));
        });
      }
      input.addEventListener("change", refreshTimeSlots);
    });
    refreshTimeSlots();

    form.removeAttribute("onsubmit");
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const service =
        $("#service-selector")?.selectedOptions[0]?.textContent.trim() ||
        "Physiotherapy";
      const day = date?.value;
      const slot = $('input[name="time_slot"]:checked', form)?.value;
      const why = reason?.value.trim() || "";

      if (!day || day < today()) return toast("Please choose today or a future date.");
      if (!slot) return toast("Please select an available time slot.");
      if (!why) return toast("Please enter the reason for your appointment.");

      const bookings = currentBookings();
      const duplicate = bookings.some(
        (b) => b.date === day && b.slot === slot && b.status !== "Cancelled"
      );
      if (duplicate) {
        return toast(
          "You already have an appointment at this date and time. Choose another slot."
        );
      }

      const item = {
        id: `PA-${Date.now().toString().slice(-8)}`,
        service,
        date: day,
        slot,
        reason: why,
        notes: notes?.value || "",
        status: "Pending",
        therapist: "To be assigned",
        email: u.email,
        createdAt: new Date().toISOString(),
      };

      bookings.unshift(item);
      setBookingsForUser(bookings);
      showModal(
        "Booking submitted",
        `Your request <strong>${esc(item.id)}</strong> for <strong>${esc(
          service
        )}</strong> on <strong>${fmtDate(day)}</strong> at <strong>${esc(
          slot
        )}</strong> has been saved with Pending status.`,
        [
          {
            label: "View My Appointments",
            className: "px-5 py-2 rounded-lg bg-[#142b45] text-white",
            fn: () => go("Myappoinment.php"),
          },
          { label: "Close", fn: hideModal },
        ]
      );
      form.reset();
      if (date) date.value = today();
    });

    const cancel = $$("button", form).find((b) =>
      /^cancel$/i.test(b.textContent.trim())
    );
    if (cancel) {
      cancel.addEventListener("click", () => {
        form.reset();
        if (date) date.value = today();
        toast("Booking form cleared.");
      });
    }
  }

  function initProfile() {
    const form = $("#profile-form");
    const u = current();

    if (form && u) {
      const values = {
        fullName: u.name,
        studentId: u.matric,
        email: u.email,
        faculty: u.faculty,
        phone: u.phone || "",
        program: u.program || "",
      };
      Object.entries(values).forEach(([id, v]) => {
        const el = $(`#${id}`, form);
        if (el) el.value = v || "";
      });

      const editable = ["fullName", "phone", "faculty", "program"];
      editable.forEach((id) => {
        const el = $(`#${id}`, form);
        if (el) el.readOnly = true;
      });

      form.addEventListener("reset", () => setTimeout(() => updateIdentity(), 0));
      form.addEventListener("submit", async (e) => {
        e.preventDefault();
        const payload = {
          name: $(`#fullName`, form)?.value.trim() || u.name,
          faculty: $(`#faculty`, form)?.value.trim() || u.faculty,
          phone: $(`#phone`, form)?.value.trim() || "",
          program: $(`#program`, form)?.value.trim() || "",
        };

        try {
          const res = await api("profile", payload);
          const updated = res.user || { ...u, ...payload };
          write(K.profile, updated);
          setCurrent(updated, !!localStorage.getItem(K.current));
          editable.forEach((id) => {
            const el = $(`#${id}`, form);
            if (el) el.readOnly = true;
          });
          updateIdentity();
          toast("Your profile has been updated.");
        } catch (err) {
          toast(err.message);
        }
      });

      const edit = $("#toggle-edit-mode-btn");
      if (edit) {
        edit.addEventListener("click", () => {
          const enable = editable.some((id) => $(`#${id}`, form)?.readOnly);
          editable.forEach((id) => {
            const el = $(`#${id}`, form);
            if (el) {
              el.readOnly = !enable;
              el.classList.toggle("ring-2", enable);
              el.classList.toggle("ring-yellow-300", enable);
            }
          });
          edit.textContent = enable ? "Done Editing" : "Edit Profile";
          toast(
            enable
              ? "You can now edit your profile. Save Changes when finished."
              : "Profile editing closed."
          );
        });
      }
    }

    const avatarInput = $("#profile-picture-input");
    const avatarPreview = $("[data-profile-avatar]");
    const avatarUploadButton = $("#upload-profile-picture");
    const avatarRemoveButton = $("#remove-profile-picture");
    if (avatarUploadButton && avatarInput) avatarUploadButton.addEventListener("click", () => avatarInput.click());
    if (avatarInput) {
      avatarInput.addEventListener("change", async () => {
        const file = avatarInput.files && avatarInput.files[0];
        if (!file) return;
        if (!/^image\/(jpeg|png|webp)$/.test(file.type)) { toast("Choose a JPG, PNG or WEBP image."); avatarInput.value = ""; return; }
        if (file.size > 2 * 1024 * 1024) { toast("Image must be 2 MB or smaller."); avatarInput.value = ""; return; }
        if (avatarPreview) avatarPreview.src = URL.createObjectURL(file);
        const fd = new FormData(); fd.append("avatar", file);
        try {
          const response = await fetch("api.php?action=avatar_upload", { method: "POST", body: fd, credentials: "same-origin" });
          const result = await response.json();
          if (!response.ok || !result.ok) throw new Error(result.message || "Upload failed.");
          const updated = result.user;
          setCurrent(updated, !!localStorage.getItem(K.current));
          if (avatarPreview) avatarPreview.src = updated.avatar_url || updated.avatar_path;
          toast("Profile picture saved successfully.");
        } catch (err) { toast(err.message); updateIdentity(); }
        avatarInput.value = "";
      });
    }
    if (avatarRemoveButton) avatarRemoveButton.addEventListener("click", async () => {
      try {
        const result = await api("avatar_remove");
        setCurrent(result.user, !!localStorage.getItem(K.current));
        if (avatarPreview) avatarPreview.src = "";
        toast("Profile picture removed.");
      } catch (err) { toast(err.message); }
    });

    const pf = $("#password-form");
    if (pf && u) {
      pf.addEventListener("submit", async (e) => {
        e.preventDefault();
        const currentPassword = $("#currentPassword")?.value || "";
        const newPassword = $("#newPassword")?.value || "";
        const confirm = $("#confirmPassword")?.value || "";

        if (newPassword.length < 8) {
          return toast("New password must contain at least 8 characters.");
        }
        if (newPassword !== confirm) return toast("New passwords do not match.");

        try {
          await api("password", { currentPassword, newPassword });
          pf.reset();
          toast("Password updated successfully.");
        } catch (err) {
          toast(err.message);
        }
      });
    }
  }

  async function initAppointments() {
    if (!/my appointments/i.test(document.title)) return;
    const table = $("table");
    if (!table) return;
    try {
      const result = await api("bookings");
      const rows = Array.isArray(result.bookings) ? result.bookings : [];
      const tbody = $("tbody", table);
      if (!tbody) return;
      tbody.innerHTML = "";
      const summary = table.parentElement;
      let empty = $("#pa-empty-appointments");
      if (!rows.length) {
        table.classList.add("hidden");
        if (!empty) {
          empty = document.createElement("section"); empty.id = "pa-empty-appointments";
          empty.className = "my-5 rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center";
          empty.innerHTML = '<div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-600"><span class="material-symbols-outlined text-3xl">event_available</span></div><h2 class="text-lg font-bold text-slate-800">No appointments yet</h2><p class="mt-2 text-sm text-slate-600">Your appointment history will appear here after you make a booking. You can still view your profile and dashboard anytime.</p><a href="Bookappoinment.php" class="mt-4 inline-flex rounded-lg bg-[#142B45] px-5 py-2.5 font-semibold text-white">Book an Appointment</a>';
          table.parentElement.append(empty);
        }
        return;
      }
      if (empty) empty.remove(); table.classList.remove("hidden");
      rows.sort((a,b) => String(b.createdAt || "").localeCompare(String(a.createdAt || "")));
      rows.forEach((b) => {
        const tr = document.createElement("tr"); tr.className = "border-b border-slate-100";
        const values = [b.id || "—", b.service || "—", `${b.date || "—"} ${b.slot ? "• " + b.slot : ""}`, b.therapist || "To be assigned", b.status || "Pending"];
        values.forEach((v) => {
          const td = document.createElement("td"); td.className = "px-4 py-4 text-sm text-slate-700"; td.textContent = v; tr.append(td);
        });
        const action = document.createElement("td"); action.className = "px-4 py-4 text-right text-sm";
        const detail = document.createElement("button"); detail.type = "button"; detail.className = "rounded-lg border px-3 py-1.5 text-slate-700"; detail.textContent = "View";
        detail.addEventListener("click", () => showModal("Appointment details", `<p><strong>ID:</strong> ${esc(b.id)}</p><p class="mt-2"><strong>Service:</strong> ${esc(b.service)}</p><p class="mt-2"><strong>Date:</strong> ${esc(b.date)} ${esc(b.slot)}</p><p class="mt-2"><strong>Status:</strong> ${esc(b.status)}</p><p class="mt-2"><strong>Reason:</strong> ${esc(b.reason || "Not provided")}</p>`, [{label:"Close",fn:hideModal}]));
        action.append(detail); tr.append(action); tbody.append(tr);
      });
    } catch (err) { toast("Unable to load appointments: " + err.message); }
  }

  function initNav() {
    const labelOf = (el) => {
      const spans = $$("span", el);
      return (spans.length ? spans[spans.length - 1].textContent : el.textContent)
        .replace(/\s+/g, " ")
        .trim()
        .toLowerCase();
    };

    const map = {
      "student dashboard": "Studentdashboard.php",
      dashboard: "Studentdashboard.php",
      "book appointment": "Bookappoinment.php",
      "book new session": "Bookappoinment.php",
      "book new appointment": "Bookappoinment.php",
      "book this service": "Bookappoinment.php",
      "book initial consultation": "Bookappoinment.php",
      "my appointments": "Myappoinment.php",
      "my profile": "Myprofile.php",
      services: "Servicepage.php",
      home: "Homepage.php",
      login: "Loginpage.php",
      "sign up here": "Signup.php",
    };

    $$("a,button").forEach((el) => {
      const label = el.textContent.replace(/\s+/g, " ").trim().toLowerCase();
      const key = Object.keys(map).find(
        (k) => label === k || label.includes(k)
      );
      if (key) {
        if (el.tagName === "A") {
          el.href = map[key];
        }
        if (el.tagName === "BUTTON" && !el.closest("form")) {
          el.addEventListener("click", () => go(map[key]));
        }
      }
    });

    $$("a,button")
      .filter((el) => /logout/i.test(el.textContent))
      .forEach((el) => {
        if (el.id === "confirm-logout-btn") return;
        el.addEventListener("click", (e) => {
          e.preventDefault();
          showLogout();
        });
      });

    const confirm = $("#confirm-logout-btn");
    if (confirm) {
      confirm.addEventListener("click", (e) => {
        e.preventDefault();
        doLogout();
      });
    }

    const close = $("#cancel-logout-btn");
    const x = $("#modal-close-icon");
    [close, x].filter(Boolean).forEach((b) =>
      b.addEventListener("click", () => {
        $("#logout-modal")?.classList.add("hidden");
        $("#logout-modal")?.classList.remove("flex");
      })
    );

    $$("a,button").forEach((el) => {
      const t = labelOf(el);
      if (
        ["support", "help desk", "read guidelines", "contact us", "call hotline"].includes(
          t
        )
      ) {
        el.addEventListener("click", (e) => {
          e.preventDefault();
          showModal(
            "PHYSIO ASSIST Support",
            '<p class="mb-3">Pusat Kesihatan UTeM – Physiotherapy Unit</p><p><strong>Clinic:</strong> Level 1, Rehabilitation Wing, Pusat Kesihatan UTeM, Durian Tunggal Campus</p><p class="mt-2"><strong>Phone:</strong> +60 6-270 2300</p><p class="mt-2"><strong>Opening hours:</strong> Monday–Friday, 8:00 AM–5:00 PM (demo information)</p>',
            [{ label: "Close", fn: hideModal }]
          );
        });
      }

      if (t === "settings") {
        el.addEventListener("click", (e) => {
          e.preventDefault();
          const u = current() || {};
          showModal(
            "Settings",
            `<div class="space-y-3"><p>Account: <strong>${esc(
              u.email || "Not signed in"
            )}</strong></p><label class="flex items-center gap-2"><input id="pa-notify" type="checkbox" checked> Enable in-page notifications</label><label class="flex items-center gap-2"><input id="pa-compact" type="checkbox"> Compact display (demo preference)</label><p class="text-xs text-slate-500">Preferences are saved in this browser only.</p></div>`,
            [
              {
                label: "Save settings",
                className:
                  "px-5 py-2 rounded-lg bg-[#f4c542] text-[#142b45] font-semibold",
                fn: () => {
                  localStorage.setItem(
                    "pa_notifications",
                    $("#pa-notify").checked ? "1" : "0"
                  );
                  localStorage.setItem(
                    "pa_compact",
                    $("#pa-compact").checked ? "1" : "0"
                  );
                  hideModal();
                  toast("Settings saved.");
                },
              },
              { label: "Close", fn: hideModal },
            ]
          );
          $("#pa-notify").checked = localStorage.getItem("pa_notifications") !== "0";
          $("#pa-compact").checked = localStorage.getItem("pa_compact") === "1";
        });
      }

      if (
        [
          "privacy policy",
          "terms of service",
          "clinical directory",
          "emergency contact",
        ].includes(t)
      ) {
        el.addEventListener("click", (e) => {
          e.preventDefault();
          showModal(
            t.replace(/\b\w/g, (c) => c.toUpperCase()),
            `<p>${
              t === "emergency contact"
                ? "For urgent medical emergencies, contact emergency services or attend the nearest emergency department."
                : t === "clinical directory"
                  ? "Contact Pusat Kesihatan UTeM for the current clinical directory."
                  : "This student demonstration stores data only in this browser. It is not an official UTeM system."
            }</p>`
          );
        });
      }
    });

    $$("button").forEach((el) => {
      const t = el.textContent.toLowerCase();
      if (t.includes("notifications")) {
        el.addEventListener("click", () =>
          showModal(
            "Notifications",
            '<div class="space-y-3"><p class="rounded-lg bg-slate-50 p-3">Your PHYSIO ASSIST portal is up to date.</p><p class="rounded-lg bg-yellow-50 p-3">Check My Appointments for booking status and schedule changes.</p></div>'
          )
        );
      }
      if (t.trim() === "mail" || t.includes("inbox")) {
        el.addEventListener("click", () =>
          showModal(
            "Inbox",
            "<p>You have no new messages. Appointment updates will appear here in this demonstration.</p>"
          )
        );
      }
    });

    $$("div.cursor-pointer").forEach((el) => {
      const t = el.textContent.toLowerCase();
      if (t.includes("read official circular") || t.includes("consultation guidelines")) {
        el.addEventListener("click", () =>
          showModal(
            "Clinical Announcement",
            "<p>Please contact Pusat Kesihatan UTeM for the latest official circular and consultation guidelines. This prototype does not connect to the clinic's live announcement system.</p>"
          )
        );
      }
    });

    const mobile = $("#mobileMenuBtn");
    if (mobile) {
      mobile.addEventListener("click", () => {
        const side = $("aside");
        if (side) {
          side.classList.toggle("hidden");
          side.classList.toggle("block");
        }
      });
    }
  }

  function showLogout() {
    const modal = $("#logout-modal");
    if (modal) {
      modal.classList.remove("hidden");
      modal.classList.add("flex");
    } else {
      showModal(
        "Log out?",
        "Are you sure you want to log out of PHYSIO ASSIST?",
        [
          { label: "Cancel", fn: hideModal },
          {
            label: "Yes, Log Out",
            className: "px-5 py-2 rounded-lg bg-[#f4c542] text-[#142b45] font-semibold",
            fn: doLogout,
          },
        ]
      );
    }
  }

  async function doLogout() {
    try {
      await api("logout");
    } catch {}
    sessionStorage.removeItem(K.current);
    localStorage.removeItem(K.current);
    go("Loginpage.php");
  }

  function downloadCSV(rows) {
    const csv = [
      ["Appointment ID", "Service", "Date", "Time", "Therapist", "Reason", "Status"],
      ...rows.map((x) => [
        x.id,
        x.service,
        x.date,
        x.slot,
        x.therapist,
        x.reason,
        x.status,
      ]),
    ]
      .map((r) =>
        r
          .map((v) => `"${String(v ?? "").replace(/"/g, '""')}"`)
          .join(",")
      )
      .join("\n");

    const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
    const url = URL.createObjectURL(blob);
    const a = document.createElement("a");
    a.href = url;
    a.download = "physioassist-appointments.csv";
    document.body.append(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
  }

  document.addEventListener("DOMContentLoaded", () => {
    updateIdentity();
    initClock();
    initLogin();
    initSignup();
    initBooking();
    initProfile();
    initAppointments();
    initNav();
  });
})();
