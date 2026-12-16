let activeTaskFilter = 'all';
let activeTaskSearch = '';
let waterGlasses = 5;
let activityMinutes = 20;
let calendarMonth = new Date(new Date().getFullYear(), new Date().getMonth(), 1);
let selectedCalendarDate = '';

const indonesiaDate = new Intl.DateTimeFormat('id-ID', {
	day: 'numeric',
	month: 'long',
	year: 'numeric',
});

/** Format a local date as an ISO date key without shifting its timezone. */
function getDateKey(date) {
	const year = date.getFullYear();
	const month = String(date.getMonth() + 1).padStart(2, '0');
	const day = String(date.getDate()).padStart(2, '0');

	return `${year}-${month}-${day}`;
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
		const dayLabel = `${new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }).format(date)}${tasksForDate.length ? `, ${tasksForDate.length} tugas` : ''}`;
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

/** Fill the date dialog with the matching task rows and their current status. */
function renderCalendarDialogTasks(dateKey) {
	const taskList = document.querySelector('[data-calendar-task-list]');
	const emptyMessage = document.querySelector('[data-calendar-empty]');
	const title = document.querySelector('[data-calendar-dialog-title]');
	const tasks = [...document.querySelectorAll('[data-calendar-task-row]')]
		.filter((task) => task.dataset.deadlineDate === dateKey);

	if (!taskList || !emptyMessage || !title) return;

	title.textContent = `Tugas ${indonesiaDate.format(new Date(`${dateKey}T12:00:00`))}`;
	taskList.replaceChildren();
	emptyMessage.classList.toggle('hidden', tasks.length > 0);

	for (const task of tasks) {
		const item = document.createElement('li');
		const taskTitle = document.createElement('span');
		const taskDetails = document.createElement('span');
		const isCompleted = task.dataset.completed === 'true';
		const time = task.querySelector('[data-task-time]')?.textContent || '';
		const estimate = task.querySelector('[data-task-estimate]')?.textContent || '';

		item.className = 'flex flex-col gap-1 py-3';
		taskTitle.className = `min-w-0 flex-1 text-sm font-semibold ${isCompleted ? 'line-through text-muted' : 'text-ink'}`;
		taskTitle.textContent = task.querySelector('[data-task-title]')?.textContent || '';
		taskDetails.className = 'text-xs text-muted';
		taskDetails.textContent = [time, estimate, isCompleted ? 'Selesai' : 'Belum selesai']
			.filter(Boolean)
			.join(' · ');
		item.append(taskTitle, taskDetails);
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

/** Refresh the task totals shown on the list page. */
function updateTaskCounts() {
	const tasks = document.querySelectorAll('[data-task]');
	let completed = 0;

	for (const task of tasks) {
		if (task.dataset.completed === 'true') completed += 1;
	}

	const counts = {
		all: tasks.length,
		open: tasks.length - completed,
		completed,
	};

	for (const [status, count] of Object.entries(counts)) {
		const element = document.querySelector(`[data-count="${status}"]`);

		if (element) element.textContent = String(count);
	}
}

/** Handle calendar, task filters, and health tracker controls. */
function handlePageClick(event) {
	const filterButton = event.target.closest('[data-task-filter]');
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

	if (filterButton) {
		activeTaskFilter = filterButton.dataset.taskFilter;
		applyTaskFilter();
		return;
	}

	const waterButton = event.target.closest('[data-water-change]');

	if (waterButton) {
		waterGlasses = Math.max(0, Math.min(8, waterGlasses + Number(waterButton.dataset.waterChange)));
		updateWaterProgress();
		return;
	}

	const activityButton = event.target.closest('[data-activity-add]');

	if (activityButton) {
		activityMinutes = Math.min(30, activityMinutes + Number(activityButton.dataset.activityAdd));
		updateActivityProgress();
	}
}

/** Filter visible task rows as the search field changes. */
function handleTaskSearch(event) {
	if (!event.target.matches('#task-search')) return;

	activeTaskSearch = event.target.value.trim().toLowerCase();
	applyTaskFilter();
}

/** Handle temporary task creation, health input, and profile feedback. */
function handlePageSubmit(event) {
	const activityForm = event.target.closest('[data-activity-form]');

	if (activityForm) {
		event.preventDefault();
		const input = activityForm.querySelector('input[name="minutes"]');
		const minutes = Number(input.value);

		if (minutes > 0) {
			activityMinutes = Math.min(30, activityMinutes + minutes);
			updateActivityProgress();
			input.value = '';
		}

		return;
	}

	const profileForm = event.target.closest('[data-profile-form]');

	if (profileForm) {
		event.preventDefault();
		document.querySelector('[data-profile-status]').textContent = 'Perubahan hanya tampil sebagai demo dan belum disimpan.';
	}
}

/** Render the current water total and progress bar. */
function updateWaterProgress() {
	const count = document.querySelector('[data-water-count]');
	const progress = document.querySelector('[data-water-progress]');

	if (count) count.textContent = String(waterGlasses);

	if (progress) {
		progress.style.width = `${(waterGlasses / 8) * 100}%`;
		progress.parentElement.setAttribute('aria-valuenow', String(waterGlasses));
	}

	const drops = document.querySelector('[data-water-drops]');

	if (drops) drops.setAttribute('aria-label', `${waterGlasses} dari 8 gelas tercatat`);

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
		progress.style.width = `${(activityMinutes / 30) * 100}%`;
		progress.parentElement.setAttribute('aria-valuenow', String(activityMinutes));
	}
}

document.addEventListener('click', handlePageClick);
document.addEventListener('input', handleTaskSearch);
document.addEventListener('submit', handlePageSubmit);

renderTaskCalendar();
