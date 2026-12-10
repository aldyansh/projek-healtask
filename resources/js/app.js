let activeTaskFilter = 'all';
let activeTaskSearch = '';
let waterGlasses = 5;
let activityMinutes = 20;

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

/** Create a task row using text nodes so user input is never parsed as HTML. */
function createTaskRow(title, description, deadline, priority) {
	const task = document.createElement('li');
	const checkbox = document.createElement('input');
	const content = document.createElement('div');
	const taskTitle = document.createElement('p');
	const taskDescription = document.createElement('p');
	const taskDeadline = document.createElement('p');
	const priorityBadge = document.createElement('span');
	const deleteButton = document.createElement('button');

	task.dataset.task = '';
	task.dataset.completed = 'false';
	task.className = 'flex items-start gap-3 border-b border-line py-4';
	checkbox.type = 'checkbox';
	checkbox.dataset.taskComplete = '';
	checkbox.setAttribute('aria-label', `Tandai ${title} selesai`);
	checkbox.className = 'mt-1 size-5 shrink-0 accent-brand';
	content.className = 'min-w-0 flex-1';
	taskTitle.className = 'font-bold';
	taskTitle.dataset.taskTitle = '';
	taskTitle.textContent = title;
	taskDescription.className = 'mt-0.5 text-sm text-muted';
	taskDescription.textContent = description || 'Tidak ada catatan tambahan.';
	taskDeadline.className = 'mt-1 text-sm text-muted';
	taskDeadline.textContent = deadline ? `Tenggat: ${deadline}` : 'Tanpa tenggat';
	priorityBadge.className = 'rounded-full bg-brand-soft px-3 py-1 text-xs font-semibold text-brand-dark';
	priorityBadge.textContent = priority;
	deleteButton.type = 'button';
	deleteButton.dataset.taskDelete = '';
	deleteButton.setAttribute('aria-label', `Hapus ${title}`);
	deleteButton.className = 'grid size-9 shrink-0 place-items-center rounded-lg text-sm font-semibold text-muted hover:bg-brand-soft hover:text-brand';
	deleteButton.textContent = '×';

	content.append(taskTitle, taskDescription, taskDeadline);
	task.append(checkbox, content, priorityBadge, deleteButton);

	return task;
}

/** Handle task filters, task deletion, and health tracker controls. */
function handlePageClick(event) {
	const filterButton = event.target.closest('[data-task-filter]');

	if (filterButton) {
		activeTaskFilter = filterButton.dataset.taskFilter;
		applyTaskFilter();
		return;
	}

	const deleteButton = event.target.closest('[data-task-delete]');

	if (deleteButton) {
		deleteButton.closest('[data-task]')?.remove();
		updateTaskCounts();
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

/** Handle task completion changes on the list page. */
function handleTaskChange(event) {
	if (!event.target.matches('[data-task-complete]')) return;

	const task = event.target.closest('[data-task]');
	task.dataset.completed = String(event.target.checked);
	task.classList.toggle('opacity-55', event.target.checked);
	task.querySelector('[data-task-title]')?.classList.toggle('line-through', event.target.checked);
	updateTaskCounts();
	applyTaskFilter();
}

/** Filter visible task rows as the search field changes. */
function handleTaskSearch(event) {
	if (!event.target.matches('#task-search')) return;

	activeTaskSearch = event.target.value.trim().toLowerCase();
	applyTaskFilter();
}

/** Handle temporary task creation, health input, and profile feedback. */
function handlePageSubmit(event) {
	const taskForm = event.target.closest('[data-task-form]');

	if (taskForm) {
		event.preventDefault();
		const formData = new FormData(taskForm);
		const title = String(formData.get('title') || '').trim();

		if (!title) return;

		const taskList = document.querySelector('[data-task-list]');
		taskList.prepend(createTaskRow(
			title,
			String(formData.get('description') || '').trim(),
			String(formData.get('deadline') || '').trim(),
			String(formData.get('priority') || 'Sedang'),
		));
		taskForm.reset();
		taskForm.closest('details').open = false;
		document.querySelector('[data-task-status]').textContent = 'Tugas ditambahkan sementara di halaman ini.';
		updateTaskCounts();
		applyTaskFilter();
		return;
	}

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
document.addEventListener('change', handleTaskChange);
document.addEventListener('input', handleTaskSearch);
document.addEventListener('submit', handlePageSubmit);
