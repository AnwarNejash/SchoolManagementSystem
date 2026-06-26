# School Management System Requirements

This project should be built in separated modules so each user dashboard stays simple.

## User Roles

- Admin: manages all school records, users, reports, permissions, and settings.
- Teacher: views assigned courses, enters marks, sees students, and follows events.
- Student: views personal marks, courses, events, and profile.
- Parent or Guardian: can be added later to view student progress and announcements.
- Accountant: can be added later for fees and payments.

## Core Modules

- User and role management: login, registration, roles, permissions, profile updates.
- Student management: admission details, guardian details, class level, student reports.
- Teacher management: teacher profile, department, assigned courses, marks entered.
- Course management: course code, course name, class level, teacher, room.
- Room management: room code, capacity, building, resources.
- Marks and reports: scores by course and year, teacher entry, student report view.
- Events and announcements: public events, dashboard events, school notices.
- Portal dashboards: separate dashboards for admin, teacher, and student.

## Recommended Future Modules

- Attendance: daily attendance by class/course with student and parent summaries.
- Timetable: class schedule, teacher schedule, room schedule.
- Fees: invoices, payments, balances, receipts.
- Exams: exam terms, subject grading, report cards, ranking rules.
- Library: books, borrowing, returns, fines.
- Transport: buses, routes, assigned students.
- Messaging: announcements by role, class, or individual.

## Current Implementation Status

- Admin Filament panel exists at `/admin`.
- Filament is the single login/auth area at `/admin/login`.
- `/`, `/login`, and `/portal` redirect into the Filament panel to avoid duplicate auth screens.
- Current database has students, teachers, rooms, courses, events, and marks.
- Reports currently cover student marks and admin summary counts.

## Next Build Priority

1. Stabilize users, roles, and login.
2. Complete student, teacher, course, room, mark, and event management.
3. Add attendance and timetable.
4. Add fee management.
5. Add richer reports and printable report cards.
