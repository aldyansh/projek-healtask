let activeTaskFilter = 'all';
let activeTaskSearch = '';
let activeActivityFilter = 'all';
let activeActivitySearch = '';
let waterGlasses = 0;
let waterTarget = 8;
let activityMinutes = 0;
let activityTarget = 30;
let calendarMonth = new Date(new Date().getFullYear(), new Date().getMonth(), 1);
let selectedCalendarDate = '';

const activeReminderToasts = new Set();

const indonesiaDate = new Intl.DateTimeFormat('id-ID', {
	day: 'numeric',
	month: 'long',
	year: 'numeric',
});

/** Read the CSRF token from the document head meta tag. */
function getCsrfToken() {
	return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

/** Read and parse the reminder configuration attached to the layout body. */
function getReminderConfig() {
	const raw = document.body?.dataset?.reminderConfig;

	if (!raw) return null;

	try {
		return JSON.parse(raw);
	} catch {
		return null;
	}
}

/** Format a local date as an ISO date key without shifting its timezone. */
function getDateKey(date) {
	const year = date.getFullYear();
	const month = String(date.getMonth() + 1).padStart(2, '0');
	const day = String(date.getDate()).padStart(2, '0');

	return `${year}-${month}-${day}`;
}

/** Initialize water and activity counters from server-rendered tracker attributes. */
function initHealthTrackerState() {
	const tracker = document.querySelector('[data-health-tracker]');

	if (!tracker) return;

	waterGlasses = Number(tracker.dataset.waterCurrent || 0);
	waterTarget = Math.max(1, Number(tracker.dataset.waterTarget || 8));
	activityMinutes = Number(tracker.dataset.activityCurrent || 0);
	activityTarget = Math.max(1, Number(tracker.dataset.activityTarget || 30));
}

/** Persist a water delta (+1 / -1) to the backend when an endpoint is configured. */
async function persistWaterDelta(delta) {
	const tracker = document.querySelector('[data-health-tracker]');
	const config = getReminderConfig();
	const endpoint = tracker?.dataset.waterEndpoint || config?.waterEndpoint;

	if (!endpoint) return null;

	try {
		const response = await fetch(endpoint, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				Accept: 'application/json',
				'X-CSRF-TOKEN': getCsrfToken(),
			},
			body: JSON.stringify({ delta }),
		});

		if (!response.ok) return null;

		return await response.json();
	} catch {
		return null;
	}
}

/** Persist added activity minutes to the backend when on the health page. */
async function persistActivityMinutes(minutes) {
	const tracker = document.querySelector('[data-health-tracker]');
	const endpoint = tracker?.dataset.activityEndpoint;

	if (!endpoint) return null;

	try {
		const response = await fetch(endpoint, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				Accept: 'application/json',
				'X-CSRF-TOKEN': getCsrfToken(),
			},
			body: JSON.stringify({ menit: minutes }),
		});

		if (!response.ok) return null;

		return await response.json();
	} catch {
		return null;
	}
}

/** Render calendar dates and their open-task deadline markers. */
function renderTaskCalendar() {
	const grid = document.querySelector('[data-calendar-grid]');
	const monthLabel = document.querySelector('[data-calendar-month]');

	if (!grid || !monthLabel) return;

	const year = calendarMonth.getFullYear();
	const month = calendarMonth.getMonth();
	const today = getDateKey(new Date());
	const taskRows = [...document.querySelectorAll('[data-calendar-task-row]')];
	const openDates = taskRows
		.filter((task) => task.dataset.completed !== 'true' && task.dataset.deadlineDate)
		.map((task) => task.dataset.deadlineDate)
		.sort();
	const nearestDeadline = openDates.find((date) => date >= today);
	const daysInMonth = new Date(year, month + 1, 0).getDate();
	const firstWeekdayOffset = (new Date(year, month, 1).getDay() + 6) % 7;

	monthLabel.textContent = new Intl.DateTimeFormat('id-ID', {
		month: 'long',
		year: 'numeric',
	}).format(calendarMonth);
	grid.replaceChildren();

	for (let index = 0; index < firstWeekdayOffset; index += 1) {
		const spacer = document.createElement('span');
		spacer.setAttribute('aria-hidden', 'true');
		grid.append(spacer);
	}

	for (let day = 1; day <= daysInMonth; day += 1) {
		const date = new Date(year, month, day);
		const dateKey = getDateKey(date);
		const tasksForDate = taskRows.filter((task) => task.dataset.deadlineDate === dateKey);
		const openTasksForDate = tasksForDate.filter((task) => task.dataset.completed !== 'true');
		const isToday = dateKey === today;
		const hasDeadline = openTasksForDate.length > 0;
		const isNearest = hasDeadline && (dateKey < today || dateKey === nearestDeadline);
		const dayLabel = `${indonesiaDate.format(date)}${tasksForDate.length ? `, ${tasksForDate.length} agenda` : ''}`;
		const dayElement = isToday || hasDeadline ? document.createElement('button') : document.createElement('span');

		if (dayElement instanceof HTMLButtonElement) {
			dayElement.type = 'button';
			dayElement.dataset.calendarDay = dateKey;
			dayElement.setAttribute('aria-label', dayLabel);
			dayElement.className = 'relative grid aspect-square min-h-10 w-full place-items-center rounded-full text-sm font-semibold transition hover:ring-2 hover:ring-brand/25';

			if (isToday) {
				dayElement.classList.add('bg-success-soft', 'text-success', 'ring-2', 'ring-success/25');
			} else if (isNearest) {
				dayElement.classList.add('bg-brand', 'text-white', 'hover:bg-brand-dark');
			} else if (hasDeadline) {
				dayElement.classList.add('bg-brand-soft', 'text-brand-dark', 'hover:bg-[#f5d6d5]');
			} else {
				dayElement.classList.add('text-ink', 'hover:bg-brand-soft');
			}

			const dayNumber = document.createElement('span');
			dayNumber.textContent = String(day);
			dayElement.append(dayNumber);

			if (isToday && hasDeadline) {
				const deadlineDot = document.createElement('span');
				deadlineDot.className = `absolute bottom-1 size-1.5 rounded-full ${isNearest ? 'bg-brand' : 'bg-brand-soft'}`;
				deadlineDot.setAttribute('aria-hidden', 'true');
				dayElement.append(deadlineDot);
			}
		} else {
			dayElement.className = 'grid aspect-square min-h-10 w-full place-items-center text-sm text-ink';
			dayElement.textContent = String(day);
		}

		grid.append(dayElement);
	}

	if (selectedCalendarDate && document.querySelector('[data-calendar-dialog]')?.open) {
		renderCalendarDialogTasks(selectedCalendarDate);
	}
}

/** Fill the date dialog with the matching task and activity rows. */
function renderCalendarDialogTasks(dateKey) {
	const taskList = document.querySelector('[data-calendar-task-list]');
	const emptyMessage = document.querySelector('[data-calendar-empty]');
	const title = document.querySelector('[data-calendar-dialog-title]');
	const tasks = [...document.querySelectorAll('[data-calendar-task-row]')]
		.filter((task) => task.dataset.deadlineDate === dateKey);

	if (!taskList || !emptyMessage || !title) return;

	title.textContent = `Agenda ${indonesiaDate.format(new Date(`${dateKey}T12:00:00`))}`;
	taskList.replaceChildren();
	emptyMessage.classList.toggle('hidden', tasks.length > 0);

	for (const task of tasks) {
		const item = document.createElement('li');
		const headerRow = document.createElement('div');
		const taskTitle = document.createElement('span');
		const taskDetails = document.createElement('span');
		const isCompleted = task.dataset.completed === 'true';
		const isActivity = task.dataset.isActivity === 'true';
		const activityIcon = task.dataset.activityIcon || '🏃';
		const time = task.querySelector('[data-task-time]')?.textContent || '';
		const estimate = task.querySelector('[data-task-estimate]')?.textContent || '';

		item.className = 'flex flex-col gap-1 py-3';
		headerRow.className = 'flex flex-wrap items-center gap-2';
		taskTitle.className = `min-w-0 flex-1 text-sm font-semibold ${isCompleted ? 'line-through text-muted' : 'text-ink'}`;
		taskTitle.textContent = task.querySelector('[data-task-title]')?.textContent || '';
		headerRow.append(taskTitle);

		if (isActivity) {
			const badge = document.createElement('span');
			badge.className = 'rounded-full bg-brand-soft px-2.5 py-0.5 text-[11px] font-semibold text-brand-dark';
			badge.textContent = `${activityIcon} Aktivitas fisik`;
			headerRow.append(badge);
		}

		taskDetails.className = 'text-xs text-muted';
		taskDetails.textContent = [time, estimate, isCompleted ? 'Selesai' : 'Belum selesai']
			.filter(Boolean)
			.join(' · ');
		item.append(headerRow, taskDetails);
		taskList.append(item);
	}
}

/** Update visible tasks and the selected state of each filter. */
function applyTaskFilter() {
	for (const task of document.querySelectorAll('[data-task]')) {
		const isCompleted = task.dataset.completed === 'true';
		const matchesFilter = activeTaskFilter === 'all'
			|| (activeTaskFilter === 'open' && !isCompleted)
			|| (activeTaskFilter === 'completed' && isCompleted);
		const matchesSearch = task.textContent.toLowerCase().includes(activeTaskSearch);

		task.hidden = !matchesFilter || !matchesSearch;
	}

	for (const button of document.querySelectorAll('[data-task-filter]')) {
		const isActive = button.dataset.taskFilter === activeTaskFilter;

		button.setAttribute('aria-pressed', String(isActive));
		button.classList.toggle('bg-brand', isActive);
		button.classList.toggle('text-white', isActive);
		button.classList.toggle('border-line', !isActive);
	}
}

/** Filter physical activity recommendation cards by duration bucket and keyword. */
function applyActivityFilter() {
	const cards = [...document.querySelectorAll('[data-activity-card]')];

	if (!cards.length) return;

	let visibleCount = 0;

	for (const card of cards) {
		const duration = Number(card.dataset.duration || 0);
		const searchableText = card.dataset.title || '';
		const matchesBucket = activeActivityFilter === 'all'
			|| (activeActivityFilter === 'short' && duration <= 10)
			|| (activeActivityFilter === 'medium' && duration >= 15 && duration <= 20)
			|| (activeActivityFilter === 'long' && duration >= 25);
		const matchesSearch = !activeActivitySearch || searchableText.includes(activeActivitySearch);
		const isVisible = matchesBucket && matchesSearch;

		card.hidden = !isVisible;
		if (isVisible) visibleCount += 1;
	}

	const emptyNotice = document.querySelector('[data-activity-empty-filter]');
	if (emptyNotice) {
		emptyNotice.classList.toggle('hidden', visibleCount > 0);
	}

	for (const button of document.querySelectorAll('[data-activity-filter]')) {
		const isActive = button.dataset.activityFilter === activeActivityFilter;

		button.setAttribute('aria-pressed', String(isActive));
		button.classList.toggle('bg-brand', isActive);
		button.classList.toggle('text-white', isActive);
		button.classList.toggle('border-line', !isActive);
	}
}

/** Update selected activity count and batch submit button state. */
function updateSelectedActivityCount() {
	const countEl = document.querySelector('[data-selected-activity-count]');
	const submitBtn = document.querySelector('[data-batch-submit-btn]');
	const selectedCount = document.querySelectorAll('[data-activity-checkbox]:checked').length;

	if (countEl) countEl.textContent = String(selectedCount);
	if (submitBtn) submitBtn.disabled = selectedCount === 0;
}

/** Open the single-activity calendar scheduling dialog pre-filled with card metadata. */
function openActivityScheduleDialog(trigger) {
	const dialog = document.querySelector('[data-activity-dialog]');

	if (!dialog) return;

	const idInput = dialog.querySelector('[data-dialog-recommendation-id]');
	const titleEl = dialog.querySelector('[data-dialog-recommendation-title]');
	const durationInput = dialog.querySelector('[data-dialog-recommendation-duration]');
	const descriptionInput = dialog.querySelector('[data-dialog-recommendation-description]');

	if (idInput) idInput.value = trigger.dataset.recommendationId || '';
	if (titleEl) titleEl.textContent = trigger.dataset.recommendationTitle || 'Aktivitas Fisik';
	if (durationInput) durationInput.value = trigger.dataset.recommendationDuration || '15';
	if (descriptionInput) descriptionInput.value = trigger.dataset.recommendationDescription || '';

	dialog.showModal();
}

/** Build the storage key prefix for a user's reminder state. */
function reminderStorageKey(userId, type, field) {
	return `healtask:reminder:${userId}:${type}:${field}`;
}

/** Return the next due timestamp for a reminder type, initializing or clamping when interval changes. */
function ensureReminderNextAt(config, type) {
	const enabled = type === 'stand' ? config.standEnabled : config.waterEnabled;
	const intervalMinutes = Math.max(1, type === 'stand' ? config.standIntervalMinutes : config.waterIntervalMinutes);
	const intervalMs = intervalMinutes * 60_000;
	const nextKey = reminderStorageKey(config.userId, type, 'nextAt');
	const intervalKey = reminderStorageKey(config.userId, type, 'interval');

	if (!enabled) {
		localStorage.removeItem(nextKey);
		localStorage.setItem(intervalKey, String(intervalMinutes));
		return null;
	}

	const previousInterval = Number(localStorage.getItem(intervalKey) || 0);
	let nextAt = Number(localStorage.getItem(nextKey) || 0);
	const now = Date.now();

	if (!nextAt || Number.isNaN(nextAt) || (previousInterval && previousInterval !== intervalMinutes)) {
		nextAt = now + intervalMs;
		localStorage.setItem(nextKey, String(nextAt));
		localStorage.setItem(intervalKey, String(intervalMinutes));
	}

	return nextAt;
}

/** Format remaining milliseconds until the next reminder into Indonesian text. */
function formatRemainingDuration(msRemaining) {
	if (msRemaining <= 0) return 'Jatuh tempo sekarang';

	const totalSeconds = Math.ceil(msRemaining / 1000);
	const minutes = Math.floor(totalSeconds / 60);
	const seconds = totalSeconds % 60;

	if (minutes >= 60) {
		const hours = Math.floor(minutes / 60);
		const remMinutes = minutes % 60;
		return remMinutes > 0 ? `${hours} jam ${remMinutes} mnt` : `${hours} jam`;
	}

	if (minutes > 0) {
		return `${minutes} mnt ${seconds} dtk`;
	}

	return `${seconds} dtk`;
}

/** Update the header bell badge count to match active reminder notifications. */
function updateReminderBadge() {
	const badge = document.querySelector('[data-reminder-badge]');

	if (!badge) return;

	const count = activeReminderToasts.size;
	badge.textContent = String(count);
	badge.classList.toggle('hidden', count === 0);
}

/** Refresh the browser notification permission button text. */
function updateBrowserNotificationButtons() {
	const buttons = document.querySelectorAll('[data-browser-notif-btn]');

	if (!buttons.length) return;

	let label = 'Aktifkan notifikasi browser';
	let disabled = false;

	if (!('Notification' in window)) {
		label = 'Browser tidak mendukung notifikasi';
		disabled = true;
	} else if (Notification.permission === 'granted') {
		label = 'Notifikasi browser aktif';
		disabled = true;
	} else if (Notification.permission === 'denied') {
		label = 'Notifikasi browser diblokir';
		disabled = true;
	}

	for (const button of buttons) {
		button.textContent = label;
		button.disabled = disabled;
	}
}

/** Trigger a native browser notification if permission has been granted. */
function sendBrowserNotification(type, title, body) {
	if (!('Notification' in window) || Notification.permission !== 'granted') return;

	try {
		new Notification(title, {
			body,
			tag: `healtask-reminder-${type}`,
		});
	} catch {
		// Ignore environments that restrict Notification constructor.
	}
}

/** Schedule the next reminder timestamp for a given type after acknowledge or snooze. */
function rescheduleReminder(config, type, delayMinutes) {
	const nextKey = reminderStorageKey(config.userId, type, 'nextAt');
	const nextAt = Date.now() + Math.max(1, delayMinutes) * 60_000;
	localStorage.setItem(nextKey, String(nextAt));
}

/** Dismiss an active reminder toast and update badge count. */
function dismissReminderToast(type, toastElement) {
	activeReminderToasts.delete(type);
	toastElement?.remove();
	updateReminderBadge();
}

/** Render an interactive in-app toast notification for stand or water reminders. */
function showReminderNotification(type, options = {}) {
	const config = getReminderConfig();
	const container = document.querySelector('[data-reminder-toast-container]');

	if (!config || !container) return;

	const existing = container.querySelector(`[data-reminder-toast="${type}"]`);
	if (existing && !options.isTest) return;
	if (existing) existing.remove();

	const copy = type === 'stand'
		? {
			eyebrow: 'Pengingat Berdiri',
			title: 'Waktunya berdiri & peregangan!',
			body: 'Kamu sudah duduk cukup lama. Berdiri dan regangkan bahu selama 1–2 menit.',
			confirmLabel: 'Sudah berdiri',
			icon: '🧍',
			intervalMinutes: config.standIntervalMinutes,
		}
		: {
			eyebrow: 'Pengingat Minum Air',
			title: 'Waktunya minum air putih!',
			body: 'Minum 1 gelas air sekarang agar tubuh tetap terhidrasi dan fokus terjaga.',
			confirmLabel: 'Sudah minum (+1 gelas)',
			icon: '💧',
			intervalMinutes: config.waterIntervalMinutes,
		};

	activeReminderToasts.add(type);
	updateReminderBadge();

	const toast = document.createElement('div');
	toast.dataset.reminderToast = type;
	toast.setAttribute('role', 'status');
	toast.className = 'pointer-events-auto rounded-2xl border border-line bg-white p-4 shadow-[0_18px_45px_rgba(51,40,42,0.22)]';

	const topRow = document.createElement('div');
	topRow.className = 'flex items-start justify-between gap-3';

	const meta = document.createElement('div');
	meta.className = 'flex items-start gap-3';

	const iconBadge = document.createElement('span');
	iconBadge.className = 'grid size-10 shrink-0 place-items-center rounded-xl bg-brand-soft text-lg';
	iconBadge.setAttribute('aria-hidden', 'true');
	iconBadge.textContent = copy.icon;

	const textWrap = document.createElement('div');
	const eyebrow = document.createElement('p');
	eyebrow.className = 'text-[11px] font-bold uppercase tracking-wide text-brand';
	eyebrow.textContent = options.isTest ? `${copy.eyebrow} (Tes)` : copy.eyebrow;

	const heading = document.createElement('p');
	heading.className = 'mt-0.5 text-sm font-bold text-ink';
	heading.textContent = copy.title;

	const bodyText = document.createElement('p');
	bodyText.className = 'mt-1 text-xs leading-5 text-muted';
	bodyText.textContent = copy.body;

	textWrap.append(eyebrow, heading, bodyText);
	meta.append(iconBadge, textWrap);

	const closeBtn = document.createElement('button');
	closeBtn.type = 'button';
	closeBtn.setAttribute('aria-label', `Tutup ${copy.eyebrow}`);
	closeBtn.className = 'grid size-7 shrink-0 place-items-center rounded-lg text-sm text-muted transition hover:bg-brand-soft hover:text-brand';
	closeBtn.textContent = '×';
	closeBtn.addEventListener('click', () => {
		rescheduleReminder(config, type, copy.intervalMinutes);
		dismissReminderToast(type, toast);
	});

	topRow.append(meta, closeBtn);

	const actions = document.createElement('div');
	actions.className = 'mt-3 flex flex-wrap gap-2';

	const confirmBtn = document.createElement('button');
	confirmBtn.type = 'button';
	confirmBtn.className = 'min-h-9 flex-1 rounded-xl bg-brand px-3 text-xs font-bold text-white transition hover:bg-brand-dark';
	confirmBtn.textContent = copy.confirmLabel;
	confirmBtn.addEventListener('click', async () => {
		if (type === 'water') {
			const data = await persistWaterDelta(1);
			if (data && typeof data.gelas_air === 'number') {
				waterGlasses = data.gelas_air;
				waterTarget = data.target_air || waterTarget;
				updateWaterProgress();
			}
		}

		rescheduleReminder(config, type, copy.intervalMinutes);
		dismissReminderToast(type, toast);
	});

	const snoozeBtn = document.createElement('button');
	snoozeBtn.type = 'button';
	snoozeBtn.className = 'min-h-9 rounded-xl border border-line px-3 text-xs font-semibold text-ink transition hover:bg-brand-soft';
	snoozeBtn.textContent = 'Tunda 10 mnt';
	snoozeBtn.addEventListener('click', () => {
		rescheduleReminder(config, type, 10);
		dismissReminderToast(type, toast);
	});

	actions.append(confirmBtn, snoozeBtn);
	toast.append(topRow, actions);
	container.append(toast);

	sendBrowserNotification(type, copy.title, copy.body);
}

/** Tick reminder timers, update countdown labels, and trigger due notifications. */
function tickHealthReminders() {
	const config = getReminderConfig();

	if (!config) return;

	const now = Date.now();

	for (const type of ['stand', 'water']) {
		const enabled = type === 'stand' ? config.standEnabled : config.waterEnabled;
		const intervalMinutes = type === 'stand' ? config.standIntervalMinutes : config.waterIntervalMinutes;
		const countdownEls = document.querySelectorAll(`[data-reminder-countdown="${type}"]`);

		if (!enabled) {
			ensureReminderNextAt(config, type);
			for (const el of countdownEls) {
				el.textContent = 'Pengingat nonaktif';
			}
			continue;
		}

		const nextAt = ensureReminderNextAt(config, type);
		const remaining = nextAt - now;

		for (const el of countdownEls) {
			el.textContent = `Aktif (setiap ${intervalMinutes} mnt) · berikutnya ${formatRemainingDuration(remaining)}`;
		}

		if (remaining <= 0 && !activeReminderToasts.has(type)) {
			showReminderNotification(type, { isTest: false });
		}
	}
}

/** Handle calendar, task filters, activities, reminder bell, and health tracker controls. */
async function handlePageClick(event) {
	const bellToggle = event.target.closest('[data-reminder-bell-toggle]');
	const popover = document.querySelector('[data-reminder-popover]');

	if (bellToggle && popover) {
		const isHidden = popover.hasAttribute('hidden');
		popover.toggleAttribute('hidden', !isHidden);
		bellToggle.setAttribute('aria-expanded', String(isHidden));
		return;
	}

	if (popover && !popover.hasAttribute('hidden') && !event.target.closest('[data-reminder-popover]')) {
		popover.setAttribute('hidden', '');
		document.querySelector('[data-reminder-bell-toggle]')?.setAttribute('aria-expanded', 'false');
	}

	const testButton = event.target.closest('[data-reminder-test]');
	if (testButton) {
		showReminderNotification(testButton.dataset.reminderTest, { isTest: true });
		return;
	}

	const browserNotifButton = event.target.closest('[data-browser-notif-btn]');
	if (browserNotifButton && 'Notification' in window) {
		await Notification.requestPermission();
		updateBrowserNotificationButtons();
		return;
	}

	const calendarShift = event.target.closest('[data-calendar-shift]');
	if (calendarShift) {
		calendarMonth = new Date(calendarMonth.getFullYear(), calendarMonth.getMonth() + Number(calendarShift.dataset.calendarShift), 1);
		renderTaskCalendar();
		return;
	}

	const calendarDay = event.target.closest('[data-calendar-day]');
	if (calendarDay) {
		selectedCalendarDate = calendarDay.dataset.calendarDay;
		renderCalendarDialogTasks(selectedCalendarDate);
		document.querySelector('[data-calendar-dialog]')?.showModal();
		return;
	}

	if (event.target.closest('[data-calendar-close]')) {
		document.querySelector('[data-calendar-dialog]')?.close();
		return;
	}

	const calendarDialog = event.target.matches('[data-calendar-dialog]') ? event.target : null;
	if (calendarDialog) {
		calendarDialog.close();
		return;
	}

	const singleScheduleButton = event.target.closest('[data-schedule-single]');
	if (singleScheduleButton) {
		openActivityScheduleDialog(singleScheduleButton);
		return;
	}

	if (event.target.closest('[data-activity-dialog-close]')) {
		document.querySelector('[data-activity-dialog]')?.close();
		return;
	}

	const activityDialog = event.target.matches('[data-activity-dialog]') ? event.target : null;
	if (activityDialog) {
		activityDialog.close();
		return;
	}

	const activityFilterButton = event.target.closest('[data-activity-filter]');
	if (activityFilterButton) {
		activeActivityFilter = activityFilterButton.dataset.activityFilter;
		applyActivityFilter();
		return;
	}

	const filterButton = event.target.closest('[data-task-filter]');
	if (filterButton) {
		activeTaskFilter = filterButton.dataset.taskFilter;
		applyTaskFilter();
		return;
	}

	const waterButton = event.target.closest('[data-water-change]');
	if (waterButton) {
		const delta = Number(waterButton.dataset.waterChange);
		waterGlasses = Math.max(0, Math.min(20, waterGlasses + delta));
		updateWaterProgress();

		const data = await persistWaterDelta(delta);
		if (data && typeof data.gelas_air === 'number') {
			waterGlasses = data.gelas_air;
			waterTarget = data.target_air || waterTarget;
			updateWaterProgress();
		}
		return;
	}

	const activityButton = event.target.closest('[data-activity-add]');
	if (activityButton) {
		const minutes = Number(activityButton.dataset.activityAdd);
		activityMinutes = Math.min(600, activityMinutes + minutes);
		updateActivityProgress();

		const data = await persistActivityMinutes(minutes);
		if (data && typeof data.menit_aktivitas === 'number') {
			activityMinutes = data.menit_aktivitas;
			activityTarget = data.target_aktivitas || activityTarget;
			updateActivityProgress();
		}
	}
}

/** Filter visible task rows, activity cards, or update multi-select counts on input. */
function handlePageInput(event) {
	if (event.target.matches('#task-search')) {
		activeTaskSearch = event.target.value.trim().toLowerCase();
		applyTaskFilter();
		return;
	}

	if (event.target.matches('#activity-search')) {
		activeActivitySearch = event.target.value.trim().toLowerCase();
		applyActivityFilter();
		return;
	}

	if (event.target.matches('[data-activity-checkbox]')) {
		updateSelectedActivityCount();
	}
}

/** Handle health activity input and demo profile feedback. */
async function handlePageSubmit(event) {
	const activityForm = event.target.closest('[data-activity-form]');

	if (activityForm) {
		event.preventDefault();
		const input = activityForm.querySelector('input[name="minutes"]');
		const minutes = Number(input.value);

		if (minutes > 0) {
			activityMinutes = Math.min(600, activityMinutes + minutes);
			updateActivityProgress();
			input.value = '';

			const data = await persistActivityMinutes(minutes);
			if (data && typeof data.menit_aktivitas === 'number') {
				activityMinutes = data.menit_aktivitas;
				activityTarget = data.target_aktivitas || activityTarget;
				updateActivityProgress();
			}
		}

		return;
	}

	const profileForm = event.target.closest('[data-profile-form]');

	if (profileForm) {
		event.preventDefault();
		document.querySelector('[data-profile-status]').textContent = 'Perubahan hanya tampil sebagai demo dan belum disimpan.';
	}
}

/** Render the current water total and progress bar across health and home views. */
function updateWaterProgress() {
	const count = document.querySelector('[data-water-count]');
	const progress = document.querySelector('[data-water-progress]');

	if (count) count.textContent = String(waterGlasses);

	for (const homeCount of document.querySelectorAll('[data-home-water-count]')) {
		homeCount.textContent = String(waterGlasses);
	}

	if (progress) {
		const percentage = Math.min(100, (waterGlasses / Math.max(1, waterTarget)) * 100);
		progress.style.width = `${percentage}%`;
		progress.parentElement.setAttribute('aria-valuenow', String(waterGlasses));
	}

	const drops = document.querySelector('[data-water-drops]');
	if (drops) drops.setAttribute('aria-label', `${waterGlasses} dari ${waterTarget} gelas tercatat`);

	for (const drop of document.querySelectorAll('[data-water-drop]')) {
		const isFilled = Number(drop.dataset.waterDrop) <= waterGlasses;
		drop.classList.toggle('text-brand', isFilled);
		drop.classList.toggle('text-line', !isFilled);
	}
}

/** Render the current activity total and progress bar. */
function updateActivityProgress() {
	const count = document.querySelector('[data-activity-count]');
	const progress = document.querySelector('[data-activity-progress]');

	if (count) count.textContent = String(activityMinutes);

	if (progress) {
		const percentage = Math.min(100, (activityMinutes / Math.max(1, activityTarget)) * 100);
		progress.style.width = `${percentage}%`;
		progress.parentElement.setAttribute('aria-valuenow', String(activityMinutes));
	}
}

document.addEventListener('click', handlePageClick);
document.addEventListener('input', handlePageInput);
document.addEventListener('change', handlePageInput);
document.addEventListener('submit', handlePageSubmit);

initHealthTrackerState();
renderTaskCalendar();
updateSelectedActivityCount();
updateBrowserNotificationButtons();
tickHealthReminders();

if (getReminderConfig()) {
	window.setInterval(tickHealthReminders, 1000);
}
