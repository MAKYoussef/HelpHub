\# 🌍 HelpHub: Donation Management Web Platform



\*\*HelpHub\*\* is an academic mini-project developed for the \*\*Programmation Web 2\*\* course at the \*\*Institut Supérieur de Gestion de Tunis (ISG)\*\*. It is a dynamic web application designed to facilitate and manage online donation collections for charitable associations.



\## 🎯 Project Scope



The platform connects \*\*Charitable Associations\*\* seeking funding for their aid projects with \*\*Donors\*\* willing to contribute. The system manages the fundraising lifecycle, from project creation to donation tracking.



\## 👤 Actors and Core Functionalities



The application logic is structured to provide distinct, authenticated experiences for two primary actors:



\### 1. Responsable Association (Association Manager)



| Functionality | Details |

| :--- | :--- |

| \*\*Authentication\*\* | Registration and Login. Session management is used for access control. |

| \*\*Campaign Creation\*\* | Multi-step process to define the project (title, description, financial goal, and deadline). The project is inserted into the `projet` table. |

| \*\*Project Management\*\* | List all deposited projects. View project details, including the total collected amount and remaining amount. Delete a project if no donations have been received yet. |

| \*\*Reporting\*\* | List all participating donors and their contribution amounts for each project. |

| \*\*Profile Management\*\* | View and modify personal and association profile details. |



\### 2. Donateur (Donor)



| Functionality | Details |

| :--- | :--- |

| \*\*Authentication\*\* | Registration and Login. |

| \*\*Browse Projects\*\* | List or search for active aid projects whose validity date is not passed and which have not yet been fully funded. |

| \*\*Make a Donation\*\* | View project details and participate with a contribution amount (must be $\\le$ the remaining amount). The donation is recorded in the `donateur\_projet` table and the project's collected amount is automatically updated in the `projet` table. |

| \*\*Donation History\*\* | List projects they have funded, displaying the individual contribution amount for each project and the total amount of their participation. |



---



\## 🛠️ Technologies Used



The project was developed following the requirements set for the course:



| Category | Technology | Role in Project |

| :--- | :--- | :--- |

| \*\*Frontend\*\* | HTML, CSS, \*\*Bootstrap\*\* | Structure and styling. |

| \*\*Client Scripting\*\* | \*\*JavaScript\*\* | Client-side input validation for all forms (e.g., CIN format, password criteria). |

| \*\*Backend\*\* | \*\*PHP\*\* | Server-side logic, form processing, session management, and database interaction. |

| \*\*Database\*\* | \*\*MySQL\*\* (via `mysqli` extension) | Data persistence for users, campaigns, and donation records. |



\## 🗄️ Database Schema



The database, named `helphub`, uses four interconnected tables:



\* \*\*`responsable\_association`\*\*: Stores manager/association profile data.

\* \*\*`donateur`\*\*: Stores donor profile data.

\* \*\*`projet`\*\*: Stores campaign details, including the goal and the current collected amount.

\* \*\*`donateur\_projet`\*\*: Records individual donations, linking donors to projects and capturing the contribution amount and date.



---



\## ⚠️ Implementation Notes (Academic Context)



The following points are based on the project's implementation as detailed in the final report:



\* \*\*Security Vulnerability:\*\* Passwords for both user types are stored and checked \*\*in plain text\*\* (unencrypted) in the database. For any system beyond an academic prototype, this must be replaced with strong password hashing (e.g., using PHP's `password\_hash()` and `password\_verify()`).

\* \*\*Data Integrity:\*\* The process of recording a donation involves two separate database operations (INSERT and UPDATE). To ensure atomic execution and guaranteed consistency, these operations should ideally be wrapped within a database \*\*transaction\*\*.

