<?php
session_start();
include('head.php');
include('config.php');

// Check if user is logged in
if (!isset($_SESSION['is_logged_in']) || !$_SESSION['is_logged_in']) {
    header('Location: index.php');
    exit();
}

// Fetch user details if needed
$user_id = $_SESSION['user_id'];
$username = $_SESSION['name'];

// Handle AJAX request for tasks (use PDO for consistency)
if (isset($_GET['action']) && $_GET['action'] === 'tasks') {
    header('Content-Type: application/json');

    // Sanitize and validate date inputs
    $start = $_GET['start'] ?? '';
    $end   = $_GET['end']   ?? '';
    if (
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $start) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end)
    ) {
        echo json_encode([]);
        exit();
    }

    // Fetch tasks for the logged-in user in the given range using PDO
    $sql = "SELECT id, title, due_date, completed
            FROM study_plans
            WHERE user_id = :user_id
              AND due_date BETWEEN :start AND :end
            ORDER BY due_date ASC";
    $stmt = $dbh->prepare($sql);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':start', $start, PDO::PARAM_STR);
    $stmt->bindParam(':end', $end, PDO::PARAM_STR);
    $stmt->execute();
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($tasks);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>📚 Student Study Planner</title>
    <style>
        body {
            background: #f8fafc;
        }

        .content {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.07);
            padding: 2rem 2.5rem;
        }

        .calander-box {
            margin-top: 1rem;
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.07);
            padding: 1.5rem 2rem;
        }

        .calender {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 0.5rem;
            font-size: 0.95rem;
            color: #495057;
        }

        .day-cell {
            min-height: 70px;
            border: 1px solid #e3e6ea;
            border-radius: 0.75rem;
            position: relative;
            padding-top: 1.7rem;
            background-color: #f9fbfd;
            margin: 2px;
            transition: box-shadow 0.2s, background 0.2s;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
        }

        .day-cell:hover {
            background: #e9f2ff;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.08);
            z-index: 2;
        }

        .day-number {
            position: absolute;
            top: 0.4rem;
            right: 0.7rem;
            font-size: 1rem;
            font-weight: 500;
            color: #6c757d;
        }

        .task-badge {
            display: block;
            margin: 0.3rem 0.1rem 0.1rem 0;
            padding: 0.3rem 0.7rem;
            font-size: 0.85rem;
            border-radius: 1rem;
            font-weight: 500;
            cursor: pointer;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: background 0.2s;
        }

        .task-completed {
            background: linear-gradient(90deg, #b2fab4 60%, #e0ffe3 100%);
            color: #256029;
            border: 1px solid #a3e6a8;
        }

        .task-pending {
            background: linear-gradient(90deg, #ffe082 60%, #fff7d6 100%);
            color: #7c5a00;
            border: 1px solid #ffe082;
        }

        .today-cell {
            border: 2.5px solid #0d6efd;
            background: #e3f0ff;
            box-shadow: 0 0 0 2px #b6d4fe;
        }

        #calendar-body {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 0.5rem;
            margin-top: 0.5rem;
            height: 400px;
        }

        .calendar-nav-btn {
            border-radius: 50%;
            width: 2.5rem;
            height: 2.5rem;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            background: #e9ecef;
            color: #0d6efd;
            transition: background 0.2s, color 0.2s;
        }

        .calendar-nav-btn:hover {
            background: #0d6efd;
            color: #fff;
        }

        @media (max-width: 768px) {
            .content {
                padding: 1rem 0.5rem;
            }

            .day-cell {
                min-height: 50px;
                font-size: 0.95rem;
            }
        }
    </style>
</head>

<body>
    <?php include('header.php'); ?>
    <section class="container py-5">
        <div class="content my-4">
            <h2 class="mb-4">📚 Welcome Back, <?php echo htmlspecialchars($username); ?>!</h2>

            <div class="row g-4">
                <!-- Today's Tasks -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <i class="bi bi-check2-circle"></i> Today's Tasks
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Math Homework - Algebra</li>
                            <li class="list-group-item">Read Chapter 3 - History</li>
                            <li class="list-group-item">Flashcards - Biology</li>
                        </ul>
                    </div>
                </div>

                <!-- Upcoming Deadlines -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <i class="bi bi-calendar-event"></i> Upcoming Deadlines
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Essay Due - Friday</li>
                            <li class="list-group-item">Science Project - Monday</li>
                            <li class="list-group-item">Quiz - Wednesday</li>
                        </ul>
                    </div>
                </div>

                <!-- Progress Tracker -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <i class="bi bi-bar-chart-line"></i> Progress Tracker
                        </div>
                        <div class="card-body">
                            <p>Math: ✅ 80%</p>
                            <p>History: ✅ 65%</p>
                            <p>Biology: ✅ 90%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 calander-box py-5">
            <p class="fw-bold text-center text-primary">Month Task view</p>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <button id="prev-month" class="calendar-nav-btn">&laquo;</button>
                <h4 id="month-title" class="mb-0"></h4>
                <button id="next-month" class="calendar-nav-btn">&raquo;</button>
            </div>

            <div class="calender text-center fw-bold border-bottom pb-2">
                <div class="col">Sun</div>
                <div class="col">Mon</div>
                <div class="col">Tue</div>
                <div class="col">Wed</div>
                <div class="col">Thu</div>
                <div class="col">Fri</div>
                <div class="col">Sat</div>
            </div>

            <div id="calendar-body" class="g-0"></div>
        </div>
    </section>
    
    <script>
        const calendarBody = document.getElementById('calendar-body');
        const monthTitle = document.getElementById('month-title');
        let currentDate = new Date();

        async function fetchTasks(start, end) {
            const url = `?action=tasks&start=${start}&end=${end}`;
            const res = await fetch(url);
            if (!res.ok) return [];
            return res.json();
        }

        function isToday(year, month, day) {
            const today = new Date();
            return today.getFullYear() === year &&
                today.getMonth() === month &&
                today.getDate() === day;
        }

        async function renderCalendar(date) {
            calendarBody.innerHTML = '';
            const year = date.getFullYear();
            const month = date.getMonth();
            monthTitle.textContent =
                date.toLocaleString('default', {
                    month: 'long',
                    year: 'numeric'
                });

            const firstDow = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const isoStart = `${year}-${String(month + 1).padStart(2, '0')}-01`;
            const isoEnd = `${year}-${String(month + 1).padStart(2, '0')}-${daysInMonth}`;

            const tasks = await fetchTasks(isoStart, isoEnd);
            const grouped = tasks.reduce((map, t) => {
                (map[t.due_date] ||= []).push(t);
                return map;
            }, {});

            const totalCells = firstDow + daysInMonth;
            for (let cell = 0; cell < totalCells; cell++) {
                const col = document.createElement('div');
                col.className = 'day-cell'; // <-- Only use day-cell, not col

                const dayNum = cell - firstDow + 1;
                if (cell >= firstDow) {
                    const isoDate = `${year}-${String(month + 1).padStart(2, '0')}-` +
                        `${String(dayNum).padStart(2, '0')}`;
                    col.innerHTML = `<div class="day-number">${dayNum}</div>`;

                    if (isToday(year, month, dayNum)) {
                        col.classList.add('today-cell');
                    }

                    (grouped[isoDate] || []).forEach(t => {
                        const span = document.createElement('span');
                        span.className = [
                            'task-badge',
                            t.completed ? 'task-completed' : 'task-pending'
                        ].join(' ');
                        span.textContent = t.title;
                        span.onclick = () => openTaskModal(t.id);
                        col.appendChild(span);
                    });
                }

                calendarBody.appendChild(col);
            }
        }

        document.getElementById('prev-month').addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar(currentDate);
        });
        document.getElementById('next-month').addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar(currentDate);
        });

        renderCalendar(currentDate);

        function openTaskModal(taskId) {
            // TODO: Implement Bootstrap modal to view/edit task
            console.log('Open modal for task', taskId);
        }
    </script>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
    </script>


    <?php include('footer.php'); ?>
    <?php include('foot.php'); ?>

</body>

</html>