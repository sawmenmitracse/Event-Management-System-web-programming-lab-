# Core Functionalities and Technology Justification

## 1. Core Functionalities

1. Multi-level authentication:
   The platform supports separate Organizer and Participant accounts with role-aware access control.
2. Secure account lifecycle:
   Users can register, log in, and log out using hashed passwords and server-side session management.
3. Event CRUD for organizers:
   Organizers can create, edit, delete, and view seminars, workshops, and meetings.
4. Registration workflow for participants:
   Participants can browse events, register for open events, and cancel their own registrations.
5. Capacity-aware event operations:
   The system prevents duplicate sign-ups and blocks registration when an event reaches full capacity or is closed.
6. Dashboard reporting:
   Organizers can review all registrations for their events, while participants can review the events they joined.
7. Persistent relational storage:
   User, event, and registration data are saved in MySQL using normalized tables and relational constraints.

## 2. Chosen Web Technologies

### PHP 8+
PHP remains a highly relevant server-side technology for content-driven and transactional web systems. It is widely used in production, has excellent hosting support, and makes server-rendered applications efficient to deliver. For this project, PHP offers a practical way to implement authentication, CRUD workflows, and data access in a maintainable structure without requiring a heavy runtime.

### MySQL with PDO
MySQL or MariaDB is a standard relational database choice for PHP applications and is commonly bundled with XAMPP in academic and professional environments. PDO provides a stable abstraction layer, prepared statements, and good security posture against SQL injection while keeping the code portable.

### HTML5, CSS3, and JavaScript
HTML5 provides semantic document structure, CSS3 enables responsive visual design, and JavaScript improves client-side usability through small interaction enhancements such as mobile navigation behavior. This combination follows modern frontend standards while keeping the application fast and accessible.

## 3. Alignment with Industry Practices and Performance Standards

1. Security:
   Passwords are hashed with `password_hash`, forms use CSRF tokens, and all database writes use prepared statements.
2. Performance:
   Server-rendered PHP pages are lightweight, reduce frontend bundle overhead, and fit well for forms-heavy systems.
3. Maintainability:
   The project separates configuration, authentication helpers, event logic, views, assets, and SQL design into distinct folders.
4. Portability:
   A plain PHP + MySQL stack runs cleanly on XAMPP, WAMP, Laragon, shared hosting, and standard LAMP setups.
5. Scalability path:
   The relational schema, role model, and modular code structure support future migration to MySQL/PostgreSQL or a larger framework if needed.

## 4. Task Management Choice

The preferred task management system for this project is Trello. Trello suits a compact student or small-team workflow because it supports backlog tracking, feature decomposition, and progress visibility without setup overhead. A practical board structure for this system would include `Backlog`, `In Progress`, `Testing`, and `Done` columns, with cards such as `Build authentication`, `Design schema`, `Implement organizer dashboard`, and `Write ethical report`.
