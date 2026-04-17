<?php

declare(strict_types=1);

require __DIR__ . '/app/helpers/bootstrap.php';

initializeDatabase();

$page = $_GET['page'] ?? 'home';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST') {
    verifyCsrf();
}

switch ($page) {
    case 'register':
        if ($method === 'POST') {
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $role = (string) ($_POST['role'] ?? 'participant');

            if ($name === '' || $email === '' || $password === '') {
                flash('error', 'Please complete all registration fields.');
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                flash('error', 'Please provide a valid email address.');
            } elseif (!in_array($role, ['organizer', 'participant'], true)) {
                flash('error', 'Please choose a valid role.');
            } elseif (findUserByEmail($email)) {
                flash('error', 'That email is already registered.');
            } else {
                createUser($name, $email, $password, $role);
                flash('success', 'Your account has been created. You can sign in now.');
                redirectTo('index.php?page=login');
            }
        }

        render('auth-register', ['title' => 'Create Account']);
        break;

    case 'login':
        if ($method === 'POST') {
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $user = findUserByEmail($email);

            if (!$user || !password_verify($password, $user['password_hash'])) {
                flash('error', 'Invalid credentials. Please try again.');
            } else {
                loginUser($user);
                flash('success', 'Welcome back, ' . $user['name'] . '.');
                redirectTo('index.php?page=dashboard');
            }
        }

        render('auth-login', ['title' => 'Login']);
        break;

    case 'logout':
        logoutUser();
        flash('success', 'You have been logged out safely.');
        redirectTo('index.php');
        break;

    case 'dashboard':
        requireLogin();
        $user = currentUser();

        if (isOrganizer()) {
            render('dashboard-organizer', [
                'title' => 'Organizer Dashboard',
                'events' => organizerEvents((int) $user['id']),
                'registrations' => organizerRegistrations((int) $user['id']),
            ]);
        } else {
            render('dashboard-participant', [
                'title' => 'Participant Dashboard',
                'registrations' => participantRegistrations((int) $user['id']),
            ]);
        }
        break;

    case 'event-create':
        requireOrganizer();

        if ($method === 'POST') {
            $payload = eventPayloadFromRequest();
            $errors = validateEventPayload($payload);

            if ($errors !== []) {
                flash('error', implode(' ', $errors));
                storeOldInput($payload);
            } else {
                createEvent((int) currentUser()['id'], $payload);
                flash('success', 'Event created successfully.');
                clearOldInput();
                redirectTo('index.php?page=dashboard');
            }
        }

        render('event-form', [
            'title' => 'Create Event',
            'formAction' => 'index.php?page=event-create',
            'event' => oldInput(),
            'submitLabel' => 'Create Event',
        ]);
        break;

    case 'event-edit':
        requireOrganizer();
        $eventId = (int) ($_GET['id'] ?? 0);
        $event = findEventById($eventId);
        abortIf(!$event || (int) $event['organizer_id'] !== (int) currentUser()['id'], 404);

        if ($method === 'POST') {
            $payload = eventPayloadFromRequest();
            $errors = validateEventPayload($payload);

            if ($errors !== []) {
                flash('error', implode(' ', $errors));
                storeOldInput($payload);
            } else {
                updateEvent($eventId, $payload);
                flash('success', 'Event updated successfully.');
                clearOldInput();
                redirectTo('index.php?page=event-view&id=' . $eventId);
            }
        }

        render('event-form', [
            'title' => 'Edit Event',
            'formAction' => 'index.php?page=event-edit&id=' . $eventId,
            'event' => oldInput($event),
            'submitLabel' => 'Save Changes',
        ]);
        break;

    case 'event-delete':
        requireOrganizer();
        $eventId = (int) ($_GET['id'] ?? 0);
        $event = findEventById($eventId);
        abortIf(!$event || (int) $event['organizer_id'] !== (int) currentUser()['id'], 404);

        if ($method === 'POST') {
            deleteEvent($eventId);
            flash('success', 'Event deleted successfully.');
            redirectTo('index.php?page=dashboard');
        }

        render('event-delete', [
            'title' => 'Delete Event',
            'event' => $event,
        ]);
        break;

    case 'event-register':
        requireParticipant();
        $eventId = (int) ($_GET['id'] ?? 0);
        $event = findEventById($eventId);
        abortIf(!$event, 404);

        if ($method === 'POST') {
            $result = registerForEvent((int) currentUser()['id'], $eventId);
            flash($result['status'], $result['message']);
            redirectTo('index.php?page=event-view&id=' . $eventId);
        }

        redirectTo('index.php?page=event-view&id=' . $eventId);
        break;

    case 'event-cancel-registration':
        requireParticipant();
        $eventId = (int) ($_GET['id'] ?? 0);

        if ($method === 'POST') {
            cancelRegistration((int) currentUser()['id'], $eventId);
            flash('success', 'Your registration has been canceled.');
        }

        redirectTo('index.php?page=dashboard');
        break;

    case 'event-view':
        $eventId = (int) ($_GET['id'] ?? 0);
        $event = findEventById($eventId);
        abortIf(!$event, 404);

        render('event-view', [
            'title' => $event['title'],
            'event' => $event,
            'attendees' => eventAttendees($eventId),
            'isRegistered' => isLoggedIn() && isParticipant() ? participantRegisteredForEvent((int) currentUser()['id'], $eventId) : false,
            'canViewAttendees' => isOrganizer() && (int) currentUser()['id'] === (int) $event['organizer_id'],
        ]);
        break;

    case 'events':
        render('events', [
            'title' => 'All Events',
            'events' => allEvents(),
        ]);
        break;

    case 'home':
    default:
        render('home', [
            'title' => 'Event Management System',
            'featuredEvents' => allEvents(3),
            'metrics' => dashboardMetrics(),
        ]);
        break;
}
