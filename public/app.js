// Sélection des éléments DOM les plus utilisés pour le dashboard et les modules.
const pageTitle = document.querySelector("#page-title");
const menuItems = [...document.querySelectorAll(".menu-item")];
const dashboardView = document.querySelector("#dashboard-view");
const heroScene = document.querySelector(".hero-scene");
const heroSlides = [...document.querySelectorAll(".hero-slide")];
const heroIndicators = [...document.querySelectorAll(".hero-indicator")];
const heroPreviousButton = document.querySelector("#hero-previous");
const heroNextButton = document.querySelector("#hero-next");
const heroToggleButton = document.querySelector("#hero-toggle");
const emptyView = document.querySelector("#empty-view");
const parametersView = document.querySelector("#parameters-view");
const moduleViews = [...document.querySelectorAll(".module-view")];
const topbar = document.querySelector("#topbar");
const settingsButton = document.querySelector(".settings-button");
const accountButton = document.querySelector("#account-button");
const settingsPanel = document.querySelector("#settings-panel");
const accountPanel = document.querySelector("#account-panel");
const soundToggle = document.querySelector("#sound-toggle");
const soundStatus = document.querySelector("#sound-status");
const notificationToggle = document.querySelector("#notification-toggle");
const notificationStatus = document.querySelector("#notification-status");
const notificationAudioButton = document.querySelector("#notification-audio-button");
const notificationAudioOptions = document.querySelector("#notification-audio-options");
const languageSelect = document.querySelector("#language-select");
const audioToggle = document.querySelector("#audio-toggle");
const audioStatus = document.querySelector("#audio-status");
const connectionStatus = document.querySelector("#connection-status");
const connectionLabel = connectionStatus.querySelector(".connection-label");
const marketFilter = document.querySelector("#market-filter");
const marketCards = [...document.querySelectorAll(".market-card")];
const cropSelect = document.querySelector("#crop-select");
const varietySelect = document.querySelector("#variety-select");
const zoneSelect = document.querySelector("#zone-select");
const calendarZoneStatus = document.querySelector("#calendar-zone-status");
const cropCycleTitle = document.querySelector("#crop-cycle-title");
const cropCycleNote = document.querySelector("#crop-cycle-note");
const cropStages = [...document.querySelectorAll(".crop-stage")];
const weatherLocationButton = document.querySelector("#weather-location-button");
const weatherSummary = document.querySelector("#weather-summary");
const weatherSourceStatus = document.querySelector("#weather-source-status");
const rainThreeDays = document.querySelector("#rain-three-days");
const rainSevenDays = document.querySelector("#rain-seven-days");
const forecastEmpty = document.querySelector("#forecast-empty");
const forecastRows = document.querySelector("#forecast-rows");
const weatherLocationState = document.querySelector("#weather-location-state");
const weatherLocationSummary = document.querySelector("#weather-location-summary");

// Charge la langue enregistrée côté navigateur si elle est disponible.
try {
  const savedLanguage = localStorage.getItem("agroclimat-language");
  if (savedLanguage && [...languageSelect.options].some((option) => option.value === savedLanguage)) {
    languageSelect.value = savedLanguage;
    document.documentElement.lang = savedLanguage;
  }
} catch {
  // La langue par defaut reste active si le stockage est bloque.
}

// Met à jour l'état visuel de la connexion Internet pour l'utilisateur.
function updateConnectionStatus() {
  const isOnline = navigator.onLine;
  connectionStatus.classList.toggle("is-online", isOnline);
  connectionStatus.classList.toggle("is-offline", !isOnline);
  connectionLabel.textContent = isOnline ? "En ligne" : "Hors ligne";
}

let activeHeroSlide = 0;
let heroAutoplayPaused = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
let heroInteractionActive = false;
let heroAutoplayTimer = null;

function showHeroSlide(index) {
  activeHeroSlide = (index + heroSlides.length) % heroSlides.length;
  heroSlides.forEach((slide, slideIndex) => {
    const isActive = slideIndex === activeHeroSlide;
    slide.classList.toggle("is-active", isActive);
    slide.setAttribute("aria-hidden", String(!isActive));
  });
  heroIndicators.forEach((indicator, indicatorIndex) => {
    const isActive = indicatorIndex === activeHeroSlide;
    indicator.classList.toggle("is-active", isActive);
    indicator.setAttribute("aria-pressed", String(isActive));
  });
}

function updateHeroAutoplay() {
  window.clearInterval(heroAutoplayTimer);
  heroAutoplayTimer = null;
  if (!heroAutoplayPaused && !heroInteractionActive && !document.hidden && !heroScene.hidden) {
    heroAutoplayTimer = window.setInterval(() => showHeroSlide(activeHeroSlide + 1), 6000);
  }
  heroToggleButton.setAttribute(
    "aria-label",
    heroAutoplayPaused ? "Reprendre le diaporama" : "Mettre le diaporama en pause"
  );
  heroToggleButton.querySelector("span").textContent = heroAutoplayPaused ? "▶" : "Ⅱ";
}

heroPreviousButton.addEventListener("click", () => {
  showHeroSlide(activeHeroSlide - 1);
  updateHeroAutoplay();
});
heroNextButton.addEventListener("click", () => {
  showHeroSlide(activeHeroSlide + 1);
  updateHeroAutoplay();
});
heroIndicators.forEach((indicator, index) => {
  indicator.addEventListener("click", () => {
    showHeroSlide(index);
    updateHeroAutoplay();
  });
});
heroToggleButton.addEventListener("click", () => {
  heroAutoplayPaused = !heroAutoplayPaused;
  updateHeroAutoplay();
});
heroScene.addEventListener("pointerenter", () => {
  heroInteractionActive = true;
  updateHeroAutoplay();
});
heroScene.addEventListener("pointerleave", () => {
  heroInteractionActive = false;
  updateHeroAutoplay();
});
heroScene.addEventListener("focusin", () => {
  heroInteractionActive = true;
  updateHeroAutoplay();
});
heroScene.addEventListener("focusout", (event) => {
  if (!heroScene.contains(event.relatedTarget)) {
    heroInteractionActive = false;
    updateHeroAutoplay();
  }
});
document.addEventListener("visibilitychange", updateHeroAutoplay);
showHeroSlide(0);
updateHeroAutoplay();

const appBaseUrl = document.querySelector('meta[name="app-base-url"]').content;
const userPreferencesKey = `agroclimat-preferences-${dashboardView.dataset.userId}`;
const cropCalendarStorageKey = `agroclimat-crop-calendar-${dashboardView.dataset.userId}`;
navigator.serviceWorker?.register(`${appBaseUrl}sw.js`, { updateViaCache: "none" })
  .then((registration) => registration.update())
  .catch((error) => console.error("Service worker update failed.", error));
window.addEventListener("online", updateConnectionStatus);
window.addEventListener("offline", updateConnectionStatus);
updateConnectionStatus();
// Gestion du bloc-notes : création, affichage et filtre des notes de l'exploitation.
const noteButton = document.querySelector("#note-button");
const noteDialog = document.querySelector("#note-dialog");
document.body.append(noteDialog);
const noteForm = document.querySelector("#note-form");
const noteTitle = document.querySelector("#note-title");
const noteCategory = document.querySelector("#note-category");
const noteScope = document.querySelector("#note-scope");
const noteInput = document.querySelector("#note-input");
const noteCount = document.querySelector("#note-count");
const noteDate = document.querySelector("#note-date");
const noteStatus = noteButton.querySelector("small");
const notesNewButton = document.querySelector("#notes-new-button");
const notesEmptyButton = document.querySelector("#notes-empty-button");
const noteViewEmpty = document.querySelector("#note-view-empty");
const notesList = document.querySelector("#notes-list");
const notesViewCount = document.querySelector("#notes-view-count");
const notesLastUpdate = document.querySelector("#notes-last-update");
const notesSearch = document.querySelector("#notes-search");
const notesTab = document.querySelector("#notes-tab");
const tasksTab = document.querySelector("#tasks-tab");
const notesNavToggle = document.querySelector("#notes-nav-toggle");
const notesNavMenu = document.querySelector("#notes-nav-menu");
const recentlyDeletedButton = document.querySelector("#recently-deleted-option");
const archivedButton = document.querySelector("#archived-option");
const actionDialog = document.querySelector("#action-dialog");
const actionForm = document.querySelector("#action-form");
const actionDialogTitle = document.querySelector("#action-dialog-title");
const actionFormFields = document.querySelector("#action-form-fields");
const actionClose = document.querySelector("#action-close");
const actionCancel = document.querySelector("#action-cancel");
const actionSave = actionForm.querySelector('button[type="submit"]');
const recordDeleteForm = document.querySelector("#record-delete-form");
const messengerNote = document.querySelector("#messenger-note");
const preferencesDialog = document.querySelector("#preferences-dialog");
const preferencesForm = document.querySelector("#preferences-form");
const preferencesZone = document.querySelector("#preferences-zone");
const preferencesClose = document.querySelector("#preferences-close");
const preferencesCancel = document.querySelector("#preferences-cancel");
let showTasksOnly = false;
let editingNoteId = null;
let noteCollectionView = "active";
let contactListing = null;

// Formulaires dynamiques utilisés pour créer ou modifier les modules de l'exploitation.
const recordForms = {
  "parcelles-cultures": {
    title: "Nouvelle parcelle",
    fields: [["name", "Nom de la parcelle", "text"], ["crop", "Culture", "text"], ["area", "Surface (ha)", "number"]]
  },
  elevage: {
    title: "Ajouter un lot",
    fields: [["name", "Nom du lot", "text"], ["animal", "Type d’animal", "text"], ["count", "Nombre d’animaux", "number"]]
  },
  stocks: {
    title: "Nouvel approvisionnement",
    fields: [["name", "Article", "text"], ["category", "Catégorie", "text"], ["quantity", "Quantité", "number"]]
  },
  materiel: {
    title: "Ajouter un matériel",
    fields: [["name", "Matériel", "text"], ["hours", "Heures d’utilisation", "number"], ["status", "État", "text"]]
  },
  finance: {
    title: "Nouvelle opération",
    fields: [["name", "Libellé", "text"], ["amount", "Montant (€)", "number"], ["date", "Date", "date"]]
  },
  marche: {
    title: "Publier une annonce",
    fields: [["name", "Titre de l’annonce", "text"], ["quantity", "Quantité proposée ou recherchée", "text"], ["details", "Description", "textarea"]]
  }
};

// Ouvre la boîte de dialogue générique pour créer, modifier ou contacter un élément.
function openActionDialog(title, action, fields, recordId = null) {
  actionForm.action = `${actionForm.dataset.actionBase}/${action}`;
  if (recordId !== null) {
    actionForm.action = `${recordDeleteForm.dataset.actionBase}/${recordId}/update`;
  }
  actionDialogTitle.textContent = title;
  actionSave.textContent = recordId === null ? "Enregistrer" : "Enregistrer les modifications";
  actionFormFields.replaceChildren();

  fields.forEach(([name, labelText, type, value, options]) => {
    const label = document.createElement("label");
    label.className = "note-label";
    label.htmlFor = `action-${name}`;
    label.textContent = labelText;
    const input = type === "textarea"
      ? document.createElement("textarea")
      : type === "select"
        ? document.createElement("select")
        : document.createElement("input");
    input.id = `action-${name}`;
    input.name = name;
    input.required = true;
    if (type !== "select") input.maxLength = name === "details" || name === "message" ? 500 : 120;
    if (type !== "textarea" && type !== "select") input.type = type;
    if (type === "select") {
      options.forEach(([optionValue, optionLabel]) => {
        const option = document.createElement("option");
        option.value = optionValue;
        option.textContent = optionLabel;
        input.append(option);
      });
    }
    if (type === "number") {
      input.min = name === "count" ? "1" : "0.01";
      input.step = name === "count" ? "1" : "any";
    }
    if (type === "date") input.value = new Date().toISOString().slice(0, 10);
    if (value !== undefined && value !== null) input.value = value;
    actionFormFields.append(label, input);
  });

  messengerNote.hidden = action !== "contact";
  contactListing = action === "contact" ? contactListing : null;
  if (action === "contact") {
    const channelSelect = actionFormFields.querySelector('[name="channel"]');
    const updateContactActionLabel = () => {
      const labels = { whatsapp: "Continuer avec WhatsApp", sms: "Continuer avec SMS", email: "Continuer avec e-mail" };
      actionSave.textContent = labels[channelSelect.value];
    };
    channelSelect.addEventListener("change", updateContactActionLabel);
    updateContactActionLabel();
  }

  actionDialog.hidden = false;
  actionFormFields.querySelector("input:not([type=hidden]), textarea, select")?.focus();
}

// Centralise les actions des boutons d'ajout, modification et suppression dans le dashboard.
document.addEventListener("click", (event) => {
  const createButton = event.target.closest("[data-create-record]");
  if (createButton) {
    const type = createButton.dataset.createRecord;
    const form = recordForms[type];
    if (!form) return;
    closeSettings();
    contactListing = null;
    openActionDialog(form.title, type, form.fields);
    return;
  }

  const editButton = event.target.closest("[data-edit-record]");
  if (editButton) {
    const type = editButton.dataset.recordType;
    const form = recordForms[type];
    if (!form) return;

    try {
      const payload = JSON.parse(editButton.dataset.recordPayload);
      const fields = form.fields.map(([name, label, inputType]) => [name, label, inputType, payload[name]]);
      closeSettings();
      contactListing = null;
      openActionDialog("Modifier l’élément", type, fields, editButton.dataset.recordId);
    } catch (error) {
      console.error("Impossible de charger l’élément à modifier.", error);
      window.alert("Impossible de charger cet élément. Rechargez la page et réessayez.");
    }

    return;
  }

  const deleteButton = event.target.closest("[data-delete-record]");
  if (!deleteButton) return;

  const recordName = deleteButton.dataset.recordName;
  const confirmation = recordName
    ? `Supprimer « ${recordName} » ? Cette action est définitive.`
    : "Supprimer définitivement cet élément ?";
  if (!window.confirm(confirmation)) return;
  recordDeleteForm.action = `${recordDeleteForm.dataset.actionBase}/${deleteButton.dataset.recordId}/delete`;
  recordDeleteForm.submit();
});

// Permet de contacter un annonceur depuis la liste du marché agricole.
document.querySelector("#market-list").addEventListener("click", (event) => {
  const button = event.target.closest(".market-contact");
  if (!button) return;
  contactListing = button.closest(".market-card").querySelector("h2").textContent.trim();
  closeSettings();
  openActionDialog("Contacter l’annonceur", "contact", [
    ["channel", "Application de messagerie", "select", "whatsapp", [
      ["whatsapp", "WhatsApp"],
      ["sms", "SMS"],
      ["email", "E-mail"]
    ]],
    ["message", "Votre message", "textarea"]
  ]);
});

actionForm.addEventListener("submit", (event) => {
  if (contactListing === null) return;

  event.preventDefault();
  const channel = actionForm.querySelector('[name="channel"]').value;
  const messageField = actionForm.querySelector('[name="message"]');
  const message = messageField.value.trim();
  messageField.setCustomValidity(message ? "" : "Saisissez un message avant de continuer.");
  if (!messageField.reportValidity()) return;

  const body = `Bonjour, je vous contacte au sujet de l’annonce « ${contactListing} ».\n\n${message}`;
  let destination;
  if (channel === "whatsapp") {
    destination = `https://wa.me/?text=${encodeURIComponent(body)}`;
  } else if (channel === "sms") {
    destination = `sms:?body=${encodeURIComponent(body)}`;
  } else if (channel === "email") {
    const query = new URLSearchParams({
      subject: `À propos de l’annonce : ${contactListing}`,
      body
    });
    destination = `mailto:?${query.toString()}`;
  } else {
    window.alert("Sélectionnez une application de messagerie valide.");
    return;
  }

  closeActionDialog();
  contactListing = null;
  if (channel === "whatsapp") {
    const messengerWindow = window.open(destination, "_blank");
    if (messengerWindow) messengerWindow.opener = null;
    else window.location.assign(destination);
    return;
  }

  window.location.assign(destination);
});

function closeActionDialog() {
  actionDialog.hidden = true;
  contactListing = null;
}

actionClose.addEventListener("click", closeActionDialog);
actionCancel.addEventListener("click", closeActionDialog);

function closePreferencesDialog() {
  preferencesDialog.hidden = true;
}

function openPreferencesDialog() {
  closeSettings();
  try {
    const savedPreferences = JSON.parse(localStorage.getItem(userPreferencesKey) ?? "{}");
    preferencesZone.value = savedPreferences.zone ?? "";
  } catch {
    preferencesZone.value = "";
  }
  const savedZoneIndex = [...zoneSelect.options].findIndex((option) => option.textContent === preferencesZone.value);
  preferencesZone.selectedIndex = savedZoneIndex >= 0 ? savedZoneIndex : 0;
  preferencesDialog.hidden = false;
  preferencesZone.focus();
}

preferencesClose.addEventListener("click", closePreferencesDialog);
preferencesCancel.addEventListener("click", closePreferencesDialog);
document.querySelector("#units-button").addEventListener("click", openPreferencesDialog);
document.querySelector("#farm-preferences-card").addEventListener("click", openPreferencesDialog);
document.querySelector("#exploitation-picker-card").addEventListener("click", () => {
  window.location.hash = "#accueil";
  window.setTimeout(() => document.querySelector(".farm-list").scrollIntoView({ behavior: "smooth", block: "center" }), 0);
});
preferencesForm.addEventListener("submit", (event) => {
  event.preventDefault();
  try {
    const savedPreferences = JSON.parse(localStorage.getItem(userPreferencesKey) ?? "{}");
    savedPreferences.zone = preferencesZone.value;
    localStorage.setItem(userPreferencesKey, JSON.stringify(savedPreferences));
    zoneSelect.selectedIndex = preferencesZone.selectedIndex;
    calendarZoneStatus.textContent = `Zone : ${preferencesZone.value}`;
    updateCropCalendar();
  } catch {
    calendarZoneStatus.textContent = `Zone : ${preferencesZone.value} (session uniquement)`;
  }
  closePreferencesDialog();
});

try {
  const savedPreferences = JSON.parse(localStorage.getItem(userPreferencesKey) ?? "{}");
  const savedZoneIndex = [...zoneSelect.options].findIndex((option) => option.textContent === savedPreferences.zone);
  if (savedZoneIndex >= 0) zoneSelect.selectedIndex = savedZoneIndex;
} catch {
  zoneSelect.selectedIndex = 0;
}

function updatePageFromHash() {
  const activeItem = menuItems.find((item) => item.hash === window.location.hash) ?? menuItems[0];
  const isParametersView = window.location.hash === "#parametres";
  const activeModuleView = moduleViews.find((view) => `#${view.dataset.moduleView}` === window.location.hash);
  const isModuleView = Boolean(activeModuleView);
  const isDashboard = activeItem.hash === "#accueil" && !isParametersView && !isModuleView;

  menuItems.forEach((item) => {
    const isActive = item === activeItem;
    item.classList.toggle("is-active", isActive);
    if (isActive) item.setAttribute("aria-current", "page");
    else item.removeAttribute("aria-current");
  });

  dashboardView.hidden = !isDashboard;
  heroScene.hidden = !isDashboard;
  updateHeroAutoplay();
  emptyView.hidden = isDashboard || isParametersView || isModuleView;
  parametersView.hidden = !isParametersView;
  moduleViews.forEach((view) => {
    view.hidden = view !== activeModuleView;
  });
  if (!isDashboard && !isParametersView && !isModuleView) pageTitle.textContent = activeItem.dataset.page;
  topbar.classList.toggle("is-scrolled", !isDashboard || window.scrollY > 30);
  document.body.classList.toggle("notes-mode", activeModuleView?.dataset.moduleView === "notes");
  notesNavMenu.hidden = true;
  notesNavToggle.setAttribute("aria-expanded", "false");
  closeSettings();
}

window.addEventListener("hashchange", updatePageFromHash);
window.addEventListener("scroll", () => {
  topbar.classList.toggle("is-scrolled", window.location.hash !== "#accueil" || window.scrollY > 30);
}, { passive: true });
updatePageFromHash();

const exploitationStorageKey = `agroclimat-exploitation-${dashboardView.dataset.userId}`;
try {
  const savedExploitation = localStorage.getItem(exploitationStorageKey);
  const selectedCard = [...document.querySelectorAll(".farm-card")]
    .find((card) => card.dataset.exploitation === savedExploitation);
  if (selectedCard) {
    document.querySelectorAll(".farm-card").forEach((card) => {
      const isSelected = card === selectedCard;
      card.classList.toggle("is-selected", isSelected);
      card.setAttribute("aria-pressed", String(isSelected));
    });
    dashboardView.dataset.exploitation = savedExploitation;
  }
} catch {
  // Le type d’exploitation par défaut reste actif si le stockage est bloqué.
}

document.querySelectorAll(".farm-card").forEach((card) => {
  card.addEventListener("click", () => {
    dashboardView.dataset.exploitation = card.dataset.exploitation;
    try {
      localStorage.setItem(exploitationStorageKey, card.dataset.exploitation);
    } catch {
      // Le choix reste actif jusqu’à la fin de la session.
    }
    document.querySelectorAll(".farm-card").forEach((farmCard) => {
      const isSelected = farmCard === card;
      farmCard.classList.toggle("is-selected", isSelected);
      farmCard.setAttribute("aria-pressed", String(isSelected));
    });
  });
});

function closeSettings() {
  settingsPanel.hidden = true;
  accountPanel.hidden = true;
  settingsButton.setAttribute("aria-expanded", "false");
  accountButton.setAttribute("aria-expanded", "false");
}

function toggleSettings() {
  const isOpen = !settingsPanel.hidden;
  accountPanel.hidden = true;
  settingsPanel.hidden = isOpen;
  settingsButton.setAttribute("aria-expanded", String(!isOpen));
}

function toggleAccount() {
  const isOpen = !accountPanel.hidden;
  settingsPanel.hidden = true;
  accountPanel.hidden = isOpen;
  settingsButton.setAttribute("aria-expanded", "false");
  accountButton.setAttribute("aria-expanded", String(!isOpen));
}

function closeNoteDialog() {
  noteDialog.hidden = true;
}

function updateNoteCount() {
  noteCount.textContent = `${noteInput.value.length} / 500`;
}

function getSavedNotes() {
  const savedNotes = localStorage.getItem(`agroclimat-notes-${dashboardView.dataset.userId}`);
  if (savedNotes) {
    try {
      return JSON.parse(savedNotes);
    } catch {
      return [];
    }
  }
  return [];
}

function saveNotes(notes) {
  localStorage.setItem(`agroclimat-notes-${dashboardView.dataset.userId}`, JSON.stringify(notes));
}

function openNoteDialog(note = null) {
  closeSettings();
  editingNoteId = note?.id ?? null;
  try {
    noteTitle.value = note?.title ?? "";
    noteCategory.value = note?.category ?? "observation";
    noteScope.value = note?.scope ?? "exploitation";
    noteInput.value = note?.content ?? "";
    noteDate.textContent = note?.updatedAt ? `Modifiée le ${new Date(note.updatedAt).toLocaleDateString("fr-FR")}` : "Nouvelle note";
  } catch {
    noteTitle.value = "";
    noteCategory.value = "observation";
    noteScope.value = "exploitation";
    noteInput.value = "";
    noteDate.textContent = "Nouvelle note";
  }
  updateNoteCount();
  noteDialog.hidden = false;
  noteTitle.focus();
}

function getSavedNote() {
  return getSavedNotes()[0] ?? null;
}

function updateNotesView() {
  const notes = getSavedNotes().filter((note) => {
    const matchesCollection = noteCollectionView === "archived"
      ? Boolean(note.archivedAt) && !note.deletedAt
      : noteCollectionView === "deleted"
        ? Boolean(note.deletedAt)
        : !note.archivedAt && !note.deletedAt;
    return matchesCollection && note.content?.trim() && (!showTasksOnly || note.category === "tache");
  });
  noteViewEmpty.hidden = notes.length > 0;
  notesViewCount.textContent = String(notes.length);
  const collectionTitle = noteCollectionView === "archived" ? "Notes archivées" : noteCollectionView === "deleted" ? "Supprimé récemment" : showTasksOnly ? "Tâches" : "Toutes les notes";
  document.querySelector("#notes-view-title").textContent = collectionTitle;
  notesLastUpdate.textContent = notes[0]?.updatedAt ? new Date(notes[0].updatedAt).toLocaleDateString("fr-FR") : "—";
  notesList.replaceChildren();
  if (!notes.length) return;
  notes.forEach((note) => {
    const card = document.createElement("article");
    card.className = "saved-note-card";
    card.dataset.noteId = note.id;
    const heading = document.createElement("div");
    heading.className = "saved-note-heading";
    const date = document.createElement("span");
    date.className = "note-view-date";
    date.textContent = note.updatedAt ? `Modifiée le ${new Date(note.updatedAt).toLocaleDateString("fr-FR")}` : "Note locale";
    heading.append(date);
    const title = document.createElement("h2");
    title.textContent = note.title || "Note de l’exploitation";
    const content = document.createElement("p");
    content.textContent = note.content;
    const footer = document.createElement("div");
    footer.className = "saved-note-footer";
    const savedLabel = document.createElement("span");
    savedLabel.textContent = "Enregistrée localement";
    if (note.deletedAt) {
      const restoreButton = document.createElement("button");
      restoreButton.className = "note-edit-button";
      restoreButton.dataset.noteAction = "restore";
      restoreButton.type = "button";
      restoreButton.textContent = "Restaurer";
      const deleteButton = document.createElement("button");
      deleteButton.className = "note-delete-view-button";
      deleteButton.dataset.noteAction = "purge";
      deleteButton.type = "button";
      deleteButton.textContent = "Supprimer définitivement";
      footer.append(savedLabel, restoreButton, deleteButton);
    } else {
      const editButton = document.createElement("button");
      editButton.className = "note-edit-button";
      editButton.type = "button";
      editButton.textContent = "Modifier";
      const archiveButton = document.createElement("button");
      archiveButton.className = "note-edit-button";
      archiveButton.dataset.noteAction = note.archivedAt ? "restore" : "archive";
      archiveButton.type = "button";
      archiveButton.textContent = note.archivedAt ? "Désarchiver" : "Archiver";
      const deleteButton = document.createElement("button");
      deleteButton.className = "note-delete-view-button";
      deleteButton.dataset.noteAction = "trash";
      deleteButton.type = "button";
      deleteButton.textContent = "Supprimer";
      footer.append(savedLabel, editButton, archiveButton, deleteButton);
    }
    card.append(heading, content, footer);
    if (note.title && note.title !== "Note de l’exploitation") card.insertBefore(title, content);
    notesList.append(card);
  });
}

notesList.addEventListener("click", (event) => {
  const card = event.target.closest(".saved-note-card");
  const note = getSavedNotes().find((item) => item.id === card?.dataset.noteId);
  if (!note) return;
  if (event.target.closest(".note-edit-button") && !event.target.closest("[data-note-action]")) openNoteDialog(note);
  const action = event.target.closest("[data-note-action]")?.dataset.noteAction;
  if (!action) return;
  if (action === "purge" && !window.confirm("Supprimer définitivement cette note ?")) return;
  const savedNotes = getSavedNotes();
  const noteIndex = savedNotes.findIndex((item) => item.id === note.id);
  if (action === "purge") savedNotes.splice(noteIndex, 1);
  if (action === "trash") savedNotes[noteIndex].deletedAt = new Date().toISOString();
  if (action === "archive") savedNotes[noteIndex].archivedAt = new Date().toISOString();
  if (action === "restore") {
    delete savedNotes[noteIndex].deletedAt;
    delete savedNotes[noteIndex].archivedAt;
  }
  saveNotes(savedNotes);
  updateNotesView();
});

recentlyDeletedButton.addEventListener("click", () => {
  noteCollectionView = "deleted";
  notesNavMenu.hidden = true;
  notesNavToggle.setAttribute("aria-expanded", "false");
  updateNotesView();
});
archivedButton.addEventListener("click", () => {
  noteCollectionView = "archived";
  notesNavMenu.hidden = true;
  notesNavToggle.setAttribute("aria-expanded", "false");
  updateNotesView();
});

function filterNotesView() {
  const notes = getSavedNotes().filter((note) => !showTasksOnly || note.category === "tache");
  const query = notesSearch.value.trim().toLowerCase();
  notesList.querySelectorAll(".saved-note-card").forEach((card) => {
    const note = notes.find((item) => item.id === card.dataset.noteId);
    const textMatches = !query || `${note?.title ?? ""} ${note?.content ?? ""}`.toLowerCase().includes(query);
    card.hidden = !textMatches;
  });
}

settingsButton.addEventListener("click", toggleSettings);
accountButton.addEventListener("click", toggleAccount);

soundToggle.addEventListener("click", () => {
  const isEnabled = soundToggle.getAttribute("aria-pressed") === "true";
  soundToggle.setAttribute("aria-pressed", String(!isEnabled));
  soundStatus.textContent = isEnabled ? "Désactivés" : "Activés";
});

notificationToggle.addEventListener("click", () => {
  const isEnabled = notificationToggle.getAttribute("aria-pressed") === "true";
  notificationToggle.setAttribute("aria-pressed", String(!isEnabled));
  notificationStatus.textContent = isEnabled ? "Désactivées" : "Activées";
});

notificationAudioButton.addEventListener("click", () => {
  const isOpen = !notificationAudioOptions.hidden;
  notificationAudioOptions.hidden = isOpen;
  notificationAudioButton.setAttribute("aria-expanded", String(!isOpen));
});

languageSelect.addEventListener("change", () => {
  document.documentElement.lang = languageSelect.value;
  try {
    localStorage.setItem("agroclimat-language", languageSelect.value);
  } catch {
    // La langue reste active pendant cette session si le stockage est bloque.
  }
});

audioToggle.addEventListener("click", () => {
  const isEnabled = audioToggle.getAttribute("aria-pressed") === "true";
  audioToggle.setAttribute("aria-pressed", String(!isEnabled));
  audioStatus.textContent = isEnabled ? "Désactivée" : "Activée";
});

notesNewButton.addEventListener("click", openNoteDialog);
notesEmptyButton.addEventListener("click", openNoteDialog);
notesTab?.addEventListener("click", () => {
  noteCollectionView = "active";
  showTasksOnly = false;
  notesTab.classList.add("is-active");
  tasksTab?.classList.remove("is-active");
  notesTab.setAttribute("aria-selected", "true");
  tasksTab?.setAttribute("aria-selected", "false");
  updateNotesView();
  filterNotesView();
});
tasksTab?.addEventListener("click", () => {
  noteCollectionView = "active";
  showTasksOnly = true;
  notesTab?.classList.remove("is-active");
  tasksTab.classList.add("is-active");
  notesTab?.setAttribute("aria-selected", "false");
  tasksTab.setAttribute("aria-selected", "true");
  updateNotesView();
  filterNotesView();
});
noteInput.addEventListener("input", updateNoteCount);
noteForm.addEventListener("submit", (event) => {
  event.preventDefault();
  const note = noteInput.value.trim();
  const title = noteTitle.value.trim() || "Note de l’exploitation";
  const notes = getSavedNotes();
  const savedNote = { id: editingNoteId ?? crypto.randomUUID(), title, content: note, category: noteCategory.value, scope: noteScope.value, updatedAt: new Date().toISOString() };
  const noteIndex = notes.findIndex((item) => item.id === editingNoteId);
  if (noteIndex >= 0) notes[noteIndex] = savedNote;
  else notes.unshift(savedNote);
  try {
    saveNotes(notes);
  } catch {
    // La note reste disponible pendant cette session si le stockage est bloque.
  }
  noteStatus.textContent = note ? "Note enregistree" : "Ajouter une note a l’exploitation";
  updateNotesView();
  closeNoteDialog();
});

updateNotesView();
notesSearch.addEventListener("input", filterNotesView);

notesNavToggle.addEventListener("click", () => {
  const isOpen = !notesNavMenu.hidden;
  notesNavMenu.hidden = isOpen;
  notesNavToggle.setAttribute("aria-expanded", String(!isOpen));
});

document.querySelectorAll("#note-cancel, #note-cancel-top").forEach((button) => {
  button.addEventListener("click", closeNoteDialog);
});

document.addEventListener("click", (event) => {
  if (!event.target.closest(".settings-menu, .welcome-account")) closeSettings();
  if (!event.target.closest(".notes-app-header")) {
    notesNavMenu.hidden = true;
    notesNavToggle.setAttribute("aria-expanded", "false");
  }
});

document.addEventListener("keydown", (event) => {
  if (event.key === "Escape") {
    closeSettings();
    closeNoteDialog();
    closeActionDialog();
    closePreferencesDialog();
  }
});

document.querySelector(".section-link").addEventListener("click", () => {
  document.querySelector(".farm-list").scrollIntoView({ behavior: "smooth", block: "center" });
});

marketFilter.addEventListener("change", () => {
  const selectedType = marketFilter.value;
  marketCards.forEach((card) => {
    card.hidden = selectedType !== "all" && card.dataset.marketType !== selectedType;
  });
});

const cropCalendars = {
  rice: {
    varieties: { "Nerica 8": 120, "Wab 56-104": 105 },
    stages: ["Préparation", "Semis", "Croissance", "Récolte"]
  },
  maize: {
    varieties: { "Maïs précoce": 90, "Maïs grain": 120 },
    stages: ["Préparation", "Semis", "Floraison", "Récolte"]
  },
  vegetables: {
    varieties: { "Tomate Roma": 85, "Gombo local": 70 },
    stages: ["Pépinière", "Repiquage", "Entretien", "Récolte"]
  }
};

function updateCropCalendar() {
  const crop = cropCalendars[cropSelect.value];
  varietySelect.replaceChildren(...Object.keys(crop.varieties).map((variety) => new Option(variety, variety)));
  const duration = crop.varieties[varietySelect.value];
  const zone = zoneSelect.options[zoneSelect.selectedIndex].textContent;
  const stageLength = Math.round(duration / crop.stages.length);
  cropCycleTitle.textContent = `${cropSelect.options[cropSelect.selectedIndex].textContent} · cycle de ${duration} jours`;
  cropCycleNote.textContent = zoneSelect.value
    ? `Modèle indicatif pour ${zone}`
    : "Modèle de planification à ajuster aux conditions locales";
  calendarZoneStatus.textContent = zoneSelect.value ? `Zone : ${zone.split(" · ")[0]}` : "Zone : non définie";
  cropStages.forEach((stage, index) => {
    const start = index * stageLength + 1;
    const end = index === crop.stages.length - 1 ? duration : (index + 1) * stageLength;
    stage.querySelector("strong").textContent = crop.stages[index];
    stage.querySelector("small").textContent = `Jours ${start} à ${end}`;
  });
  localStorage.setItem(cropCalendarStorageKey, JSON.stringify({ crop: cropSelect.value, variety: varietySelect.value, zone: zoneSelect.value }));
}

try {
  const savedCalendar = JSON.parse(localStorage.getItem(cropCalendarStorageKey) ?? "{}");
  if (Object.hasOwn(cropCalendars, savedCalendar.crop)) cropSelect.value = savedCalendar.crop;
  if (savedCalendar.zone && [...zoneSelect.options].some((option) => option.value === savedCalendar.zone)) zoneSelect.value = savedCalendar.zone;
} catch {
  cropSelect.value = "rice";
}

cropSelect.addEventListener("change", updateCropCalendar);
varietySelect.addEventListener("change", updateCropCalendar);
zoneSelect.addEventListener("change", updateCropCalendar);
updateCropCalendar();

function updateWeatherFromCoordinates(latitude, longitude) {
  const query = new URLSearchParams({
    latitude: latitude.toFixed(5),
    longitude: longitude.toFixed(5),
    current: "temperature_2m,relative_humidity_2m,precipitation,wind_speed_10m",
    daily: "precipitation_sum,wind_speed_10m_max",
    forecast_days: "7",
    timezone: "auto"
  });
  weatherSourceStatus.textContent = "Chargement des données météo de la parcelle...";
  fetch(`https://api.open-meteo.com/v1/forecast?${query}`)
    .then((response) => {
      if (!response.ok) throw new Error("weather-request-failed");
      return response.json();
    })
    .then((weather) => {
      const dailyRain = weather.daily?.precipitation_sum;
      const dailyTimes = weather.daily?.time;
      const dailyWind = weather.daily?.wind_speed_10m_max;
      const current = weather.current;
      if (!Number.isFinite(current?.temperature_2m)
        || !Number.isFinite(current?.wind_speed_10m)
        || !Array.isArray(dailyRain)
        || !Array.isArray(dailyTimes)
        || !Array.isArray(dailyWind)
        || dailyRain.length !== dailyTimes.length
        || dailyWind.length !== dailyTimes.length
        || !dailyRain.every((value) => Number.isFinite(value))
        || !dailyWind.every((value) => Number.isFinite(value))) {
        throw new Error("weather-response-invalid");
      }

      weatherSummary.textContent = `${Math.round(current.temperature_2m)}°C · ${Math.round(current.wind_speed_10m)} km/h`;
      rainThreeDays.textContent = `${Math.round(dailyRain.slice(0, 3).reduce((total, value) => total + value, 0))} mm`;
      rainSevenDays.textContent = `${Math.round(dailyRain.reduce((total, value) => total + value, 0))} mm`;
      const rows = dailyTimes.map((day, index) => {
        const row = document.createElement("div");
        row.className = "forecast-row";

        const date = document.createElement("strong");
        date.textContent = new Intl.DateTimeFormat("fr-FR", {
          weekday: "short",
          day: "2-digit",
          month: "short"
        }).format(new Date(`${day}T12:00:00Z`));
        row.append(date);

        const precipitation = document.createElement("span");
        precipitation.className = "rain-value";
        precipitation.textContent = `${Math.round(dailyRain[index])} mm`;
        row.append(precipitation);

        const wind = document.createElement("span");
        wind.textContent = `${Math.round(dailyWind[index])} km/h`;
        row.append(wind);

        return row;
      });
      forecastRows.replaceChildren(...rows);
      forecastEmpty.hidden = rows.length > 0;
      weatherLocationState.textContent = "Active";
      weatherLocationSummary.textContent = `Prévisions chargées pour ${latitude.toFixed(3)}°, ${longitude.toFixed(3)}°.`;
      weatherSourceStatus.textContent = `Données Open-Meteo · ${latitude.toFixed(3)}°, ${longitude.toFixed(3)}°`;
    })
    .catch(() => {
      weatherSummary.textContent = "Données indisponibles";
      rainThreeDays.textContent = "—";
      rainSevenDays.textContent = "—";
      forecastRows.replaceChildren();
      forecastEmpty.hidden = false;
      weatherLocationState.textContent = "Indisponible";
      weatherLocationSummary.textContent = "Aucune prévision disponible pour cette position.";
      weatherSourceStatus.textContent = "Impossible de charger les prévisions. Vérifiez la connexion puis réessayez.";
    });
}

function requestLocalWeather() {
  if (!navigator.geolocation) {
    weatherSourceStatus.textContent = "La géolocalisation n’est pas disponible sur cet appareil.";
    return;
  }
  weatherLocationButton.disabled = true;
  navigator.geolocation.getCurrentPosition(
    ({ coords }) => {
      weatherLocationButton.disabled = false;
      updateWeatherFromCoordinates(coords.latitude, coords.longitude);
    },
    () => {
      weatherLocationButton.disabled = false;
      weatherSummary.textContent = "Position requise";
      rainThreeDays.textContent = "—";
      rainSevenDays.textContent = "—";
      forecastRows.replaceChildren();
      forecastEmpty.hidden = false;
        weatherLocationState.textContent = "Inactive";
        weatherLocationSummary.textContent = "La position n’a pas été autorisée.";
      weatherSourceStatus.textContent = "Position non autorisée · cliquez sur Ma position pour réessayer";
    },
    { enableHighAccuracy: true, timeout: 8000, maximumAge: 300000 }
  );
}

weatherLocationButton.addEventListener("click", requestLocalWeather);