# Structured Report: Ethical Impact and Professional Practice

## Project Overview

The Event Management System supports professional event workflows for seminars, workshops, and meetings. It separates Organizer and Participant responsibilities through role-based access control and centralizes registration management in a database-driven web platform.

## Ethical Evaluation Framework

### 1. Data Privacy
The system stores personal data such as names, email addresses, and account credentials. Ethical handling of this data requires data minimization, secure storage, and transparent purpose limitation.

Evaluation:
1. Passwords are stored as hashes rather than plain text.
2. Access to event management features is restricted by user role.
3. Registration data is limited to information needed for event operations.
4. A future production version should add HTTPS, privacy notices, retention policies, and audit logging.

### 2. Security and Trust
Users trust the system to protect registration data and prevent unauthorized actions.

Evaluation:
1. Prepared statements reduce SQL injection risk.
2. CSRF tokens help prevent unauthorized form submissions.
3. Session-based authentication establishes controlled access to private dashboards.
4. A production release should also add rate limiting, email verification, and stronger password policy enforcement.

### 3. Accessibility and Inclusion
An event platform should serve users with different devices, network conditions, and ability levels.

Evaluation:
1. The interface uses semantic HTML structure and readable contrast.
2. The application is responsive for smaller screens.
3. Clear role labels and action buttons improve task clarity.
4. Future improvements should include ARIA enhancement, keyboard-flow review, screen-reader testing, and multilingual support.

### 4. Fairness and Responsible Use
Role separation supports fairness by ensuring organizers manage events while participants cannot modify organizational records.

Evaluation:
1. Access control prevents privilege abuse.
2. Capacity-aware registration prevents oversubscription and inconsistent attendance records.
3. Clear status labels such as `open`, `closed`, and `canceled` improve procedural transparency.

## Professional Citation Standards

The following references support the technical and ethical choices in this project.

1. Mozilla Developer Network. "HTTP Cookies." MDN Web Docs, https://developer.mozilla.org/.
2. PHP Documentation. "Password Hashing Functions." PHP Manual, https://www.php.net/manual/en/book.password.php.
3. PHP Documentation. "PDO." PHP Manual, https://www.php.net/manual/en/book.pdo.php.
4. World Wide Web Consortium. "Web Content Accessibility Guidelines (WCAG) Overview." W3C, https://www.w3.org/WAI/standards-guidelines/wcag/.
5. NIST. "Digital Identity Guidelines." National Institute of Standards and Technology, https://www.nist.gov/.

## Conclusion

The project delivers practical business value by streamlining event operations, but its broader impact depends on responsible stewardship of user data, inclusive interaction design, and transparent operational policies. The current implementation establishes an ethical baseline and provides a realistic path for stronger production-grade controls.
