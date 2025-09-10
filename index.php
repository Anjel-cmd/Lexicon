<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Library Management Dashboard</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.15);
        }
        .container-padding { padding: 24px; }
        @media (min-width: 768px) {
            .container-padding { padding: 48px; }
        }
        /* Keyframe animation for a soft fade-in and slight upward movement */
        @keyframes fadeInMoveUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animated-card {
            animation: fadeInMoveUp 0.8s ease-out forwards;
        }
    </style>
</head>
<body class="bg-gray-100 flex min-h-screen">
    <!-- Global App Container -->
    <div id="app" class="w-full flex">
        <!-- Login Page (default) -->
        <div id="loginPage" class="flex flex-col md:flex-row items-center justify-center w-full min-h-screen container-padding bg-gray-100">
            <div class="md:w-1/2 p-8 md:p-16 text-center md:text-left">
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 mb-4">Lexicon : Library Management</h1>
                <p class="text-lg text-gray-600">The smarter way to organize books and empower readers online</p>
            </div>
            <div class="md:w-1/2 bg-white rounded-2xl shadow-xl p-8 max-w-lg w-full transition-all duration-300">
                <h2 id="loginTitle" class="text-2xl font-bold text-center text-gray-800 mb-6">User Login</h2>
                <form id="loginForm" class="space-y-4">
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                        <input type="text" id="username" name="username" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2" required />
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input type="password" id="password" name="password" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2" required />
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 transition duration-300">Login</button>
                    <div id="loginMessage" class="text-red-500 text-center mt-4 hidden"></div>
                </form>
                <div class="text-center mt-6">
                    <button id="switchRoleBtn" class="text-blue-600 hover:underline">Switch to Admin Login</button>
                </div>
            </div>
        </div>

        <!-- Dashboard Container (hidden by default) -->
        <div id="mainDashboard" class="hidden w-full flex">
            <!-- Sidebar Navigation -->
            <nav id="navMenu">
                <div>
                    <div >Admin Dashboard</div>
                    <ul>
                        <li><a href="#" id="nav-dashboard">Dashboard</a></li>
                        <li><a href="#" id="nav-browse"></a></li>
                        <li id="user-myborrows-link"><a href="#" id="nav-myborrows">My Borrows</a></li>
                        <li id="user-history-link"><a href="#" id="nav-history">Borrow History</a></li>
                        <li><a href="#" id="nav-profile">Profile</a></li>
                        <li id="admin-managebooks-link"><a href="#" id="nav-managebooks">Manage Books</a></li>
                        <li id="admin-borrowrequests-link"><a href="#" id="nav-borrowrequests">Borrow Requests</a></li>
                        <li id="admin-managemembers-link"><a href="#" id="nav-managemembers">Manage Members</a></li>
                    </ul>
                </div>
                <button id="logoutBtn">Logout</button>
            </nav>

            <!-- Main Content Area -->
            <main>
                <!-- User Dashboard Page -->
                <div id="userDashboard">
                    <h1>User Dashboard</h1>
                    <div id="userWelcome"></div>
                    <div>
                        <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-200">
                            <h2 class="text-xl font-semibold mb-4 text-gray-800">Approved Borrows</h2>
                            <ul id="approvedBorrowsList" class="space-y-3"></ul>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-200">
                            <h2 class="text-xl font-semibold mb-4 text-gray-800">Pending Requests</h2>
                            <ul id="pendingRequestsList" class="space-y-3"></ul>
                        </div>
                    </div>
                </div>

                <!-- Admin Dashboard Page -->
                <div id="adminDashboard" class="hidden">
                    <h1 class="text-3xl font-bold mb-6 text-gray-800">Admin Dashboard</h1>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-blue-500 text-white p-6 rounded-2xl shadow-md">
                            <h2 class="text-xl font-medium">Total Books</h2>
                            <p id="stat-total-books" class="text-4xl font-bold mt-2">0</p>
                        </div>
                        <div class="bg-purple-500 text-white p-6 rounded-2xl shadow-md">
                            <h2 class="text-xl font-medium">Total Members</h2>
                            <p id="stat-total-members" class="text-4xl font-bold mt-2">0</p>
                        </div>
                        <div class="bg-yellow-500 text-white p-6 rounded-2xl shadow-md">
                            <h2 class="text-xl font-medium">Pending Requests</h2>
                            <p id="stat-pending-requests" class="text-4xl font-bold mt-2">0</p>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-200">
                        <h2 class="text-xl font-semibold mb-4 text-gray-800">Quick Actions</h2>
                        <div class="flex flex-col md:flex-row gap-4">
                            <button id="quick-manage-books" class="bg-gray-200 text-gray-800 font-medium py-3 px-6 rounded-xl hover:bg-gray-300 transition-colors duration-200">Manage Books</button>
                            <button id="quick-view-requests" class="bg-gray-200 text-gray-800 font-medium py-3 px-6 rounded-xl hover:bg-gray-300 transition-colors duration-200">View Requests</button>
                        </div>
                    </div>
                </div>

                <!-- Browse Books Page (shared) -->
                <div id="browseBooksPage" class="hidden">
                    <h1 class="text-3xl font-bold mb-6 text-gray-800">Browse Books</h1>
                    <div class="flex flex-col md:flex-row gap-4 mb-6">
                        <input type="text" id="browse-search" placeholder="Search by title or author..." class="flex-1 px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200" />
                        <select id="browse-category" class="px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                            <option value="all">All Categories</option>
                        </select>
                    </div>
                    <div id="bookListContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"></div>
                </div>

                <!-- My Borrows Page (User only) -->
                <div id="myBorrowsPage" class="hidden">
                    <h1 class="text-3xl font-bold mb-6 text-gray-800">My Borrows</h1>
                    <div id="myBorrowsContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"></div>
                </div>

                <!-- Borrow History Page (User only) -->
                <div id="borrowHistoryPage" class="hidden">
                    <h1 class="text-3xl font-bold mb-6 text-gray-800">Borrow History</h1>
                    <div id="borrowHistoryContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"></div>
                </div>

                <!-- Profile Page (Both) -->
                <div id="profilePage" class="hidden">
                    <h1 class="text-3xl font-bold mb-6 text-gray-800">Profile</h1>
                    <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-200 max-w-2xl">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center text-xl font-bold text-gray-700" id="profileAvatar">U</div>
                            <div>
                                <p class="text-gray-500">Signed in as</p>
                                <h2 class="text-2xl font-semibold text-gray-800" id="profileUsername">username</h2>
                                <span class="inline-block mt-1 px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700" id="profileRole">role</span>
                            </div>
                        </div>
                        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Username</label>
                                <input id="profileUsernameInput" type="text" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2" disabled />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Role</label>
                                <input id="profileRoleInput" type="text" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2" disabled />
                            </div>
                        </div>
                        <p class="text-sm text-gray-500 mt-4">(This is a demo. In your PHP/MySQL app, populate more fields like full name, email, avatar, etc., and allow edits that save to the database.)</p>
                    </div>
                </div>

                <!-- Manage Books Page (Admin only) -->
                <div id="manageBooksPage" class="hidden">
                    <h1 class="text-3xl font-bold mb-6 text-gray-800">Manage Books</h1>
                    <button id="addBookBtn" class="bg-green-600 text-white font-bold py-2 px-6 rounded-xl hover:bg-green-700 transition duration-300 mb-6">Add New Book</button>
                    <div id="addBookForm" class="hidden bg-white p-6 rounded-2xl shadow-md border border-gray-200 mb-6">
                        <h2 id="bookFormTitle" class="text-xl font-semibold mb-4 text-gray-800">Add New Book</h2>
                        <form id="addBookFormElement" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="book-title" class="block text-sm font-medium text-gray-700">Title</label>
                                <input type="text" id="book-title" name="book-title" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2" required />
                            </div>
                            <div>
                                <label for="book-author" class="block text-sm font-medium text-gray-700">Author</label>
                                <input type="text" id="book-author" name="book-author" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2" required />
                            </div>
                            <div class="md:col-span-2">
                                <label for="book-desc" class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea id="book-desc" name="book-desc" rows="3" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"></textarea>
                            </div>
                            <div>
                                <label for="book-category" class="block text-sm font-medium text-gray-700">Category</label>
                                <input type="text" id="book-category" name="book-category" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2" required />
                            </div>
                            <div>
                                <label for="book-image" class="block text-sm font-medium text-gray-700">Cover Image URL</label>
                                <input type="text" id="book-image" name="book-image" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2" placeholder="e.g., https://placehold.co/200x300" />
                            </div>
                            <div>
                                <label for="book-pdf" class="block text-sm font-medium text-gray-700">Book PDF (URL)</label>
                                <input type="text" id="book-pdf" name="book-pdf" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2" placeholder="e.g., https://example.com/book.pdf" required />
                            </div>
                            <div>
                                <label for="book-copies" class="block text-sm font-medium text-gray-700">Number of Copies</label>
                                <input type="number" id="book-copies" name="book-copies" min="1" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2" required />
                            </div>
                            <div class="md:col-span-2 flex justify-end gap-3 mt-6">
                                <button id="saveBookBtn" type="button" class="bg-blue-600 text-white font-bold py-2 px-6 rounded-xl hover:bg-blue-700 transition duration-300">Save Book</button>
                                <button id="cancelBookBtn" type="button" class="bg-gray-300 text-gray-800 font-bold py-2 px-6 rounded-xl hover:bg-gray-400 transition duration-300">Cancel</button>
                            </div>
                        </form>
                    </div>
                    <div id="manageBooksList" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"></div>
                </div>

                <!-- Borrow Requests Page (Admin only) -->
                <div id="borrowRequestsPage" class="hidden">
                    <h1 class="text-3xl font-bold mb-6 text-gray-800">Borrow Requests</h1>
                    <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-200">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600">Book Title</th>
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600">Member Username</th>
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600">Request Date</th>
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="requestsTableBody"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Manage Members Page (Admin only) -->
                <div id="manageMembersPage" class="hidden">
                    <h1 class="text-3xl font-bold mb-6 text-gray-800">Manage Members</h1>
                    <button id="addMemberBtn" class="bg-green-600 text-white font-bold py-2 px-6 rounded-xl hover:bg-green-700 transition duration-300 mb-6">Add New Member</button>
                    <div id="addMemberForm" class="hidden bg-white p-6 rounded-2xl shadow-md border border-gray-200 mb-6">
                        <h2 id="memberFormTitle" class="text-xl font-semibold mb-4 text-gray-800">Add New Member</h2>
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label for="member-username" class="block text-sm font-medium text-gray-700">Username</label>
                                <input type="text" id="member-username" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2" required />
                            </div>
                            <div>
                                <label for="member-phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                                <input type="tel" id="member-phone" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2" pattern="[0-9]{10}" placeholder="e.g., 1234567890" required />
                            </div>
                            <div>
                                <label for="member-password" class="block text-sm font-medium text-gray-700">Password</label>
                                <input type="password" id="member-password" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2" required />
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end gap-3">
                            <button id="saveMemberBtn" class="bg-blue-600 text-white font-bold py-2 px-6 rounded-xl hover:bg-blue-700 transition duration-300">Save Member</button>
                            <button id="cancelMemberBtn" class="bg-gray-300 text-gray-800 font-bold py-2 px-6 rounded-xl hover:bg-gray-400 transition duration-300">Cancel</button>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-200">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600">Username</th>
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600">Phone Number</th>
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600">Role</th>
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="membersTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal -->
    <div id="modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl p-6 shadow-2xl w-full max-w-sm">
            <h3 id="modalTitle" class="text-lg font-bold mb-2 text-gray-800"></h3>
            <p id="modalMessage" class="text-gray-600 mb-4"></p>
            <div class="flex justify-end">
                <button id="modalCloseBtn" class="bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300">OK</button>
            </div>
        </div>
    </div>

    <script>
        // --- DATA (Simulated DB) ---
        let users = [
            { id: 1, username: 'user', password: 'password', phone: '1234567890', role: 'user' },
            { id: 2, username: 'admin', password: 'adminpassword', phone: '0987654321', role: 'admin' },
            { id: 3, username: 'jane', password: 'password', phone: '1122334455', role: 'user' },
        ];

        let books = [
            { id: 1, title: 'The Lord of the Rings', author: 'J.R.R. Tolkien', description: 'A timeless classic fantasy epic.', category: 'Fantasy', coverImage: 'https://placehold.co/200x300/a855f7/ffffff?text=LOTR', pdfLink: 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf', total_copies: 5 },
            { id: 2, title: 'Dune', author: 'Frank Herbert', description: 'A science fiction masterpiece about a desert planet.', category: 'Science Fiction', coverImage: 'https://placehold.co/200x300/f59e0b/ffffff?text=Dune', pdfLink: 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf', total_copies: 5 },
            { id: 3, title: 'Pride and Prejudice', author: 'Jane Austen', description: 'A classic novel of manners and romance.', category: 'Classic', coverImage: 'https://placehold.co/200x300/4ade80/ffffff?text=P&P', pdfLink: 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf', total_copies: 5 },
            { id: 4, title: "The Hitchhiker's Guide to the Galaxy", author: 'Douglas Adams', description: 'A comedic science fiction series.', category: 'Science Fiction', coverImage: 'https://placehold.co/200x300/60a5fa/ffffff?text=HHGTTG', pdfLink: 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf', total_copies: 5 },
        ];

        let borrowRequests = [
            { id: 1, userId: 1, bookId: 2, requestDate: '2023-10-26', status: 'Pending' },
            { id: 2, userId: 1, bookId: 1, requestDate: '2023-10-20', status: 'Approved', dueDate: '2023-11-03' },
            { id: 3, userId: 3, bookId: 4, requestDate: '2023-10-25', status: 'Pending' },
        ];

        // Load data from localStorage if available
        const storedUsers = localStorage.getItem('users');
        if (storedUsers) {
            users = JSON.parse(storedUsers);
        }

        const storedBooks = localStorage.getItem('books');
        if (storedBooks) {
            books = JSON.parse(storedBooks);
        }

        const storedBorrowRequests = localStorage.getItem('borrowRequests');
        if (storedBorrowRequests) {
            borrowRequests = JSON.parse(storedBorrowRequests);
        }

        let categories = [...new Set(books.map((book) => book.category))];
        let loggedInUser = null;

        // Function to save data to localStorage
        function saveData() {
            localStorage.setItem('users', JSON.stringify(users));
            localStorage.setItem('books', JSON.stringify(books));
            localStorage.setItem('borrowRequests', JSON.stringify(borrowRequests));
        }

        // --- DOM Refs ---
        const loginPage = document.getElementById('loginPage');
        const mainDashboard = document.getElementById('mainDashboard');

        const loginTitle = document.getElementById('loginTitle');
        const loginForm = document.getElementById('loginForm');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const loginMessage = document.getElementById('loginMessage');
        const switchRoleBtn = document.getElementById('switchRoleBtn');

        const userDashboardPage = document.getElementById('userDashboard');
        const adminDashboardPage = document.getElementById('adminDashboard');
        const browseBooksPage = document.getElementById('browseBooksPage');
        const myBorrowsPage = document.getElementById('myBorrowsPage');
        const borrowHistoryPage = document.getElementById('borrowHistoryPage');
        const profilePage = document.getElementById('profilePage');
        const manageBooksPage = document.getElementById('manageBooksPage');
        const borrowRequestsPage = document.getElementById('borrowRequestsPage');
        const manageMembersPage = document.getElementById('manageMembersPage');
        const myBorrowsContainer = document.getElementById('myBorrowsContainer');
        const borrowHistoryContainer = document.getElementById('borrowHistoryContainer');

        const navLinks = document.querySelectorAll('#navMenu a');
        const userMyBorrowsLink = document.getElementById('user-myborrows-link');
        const userHistoryLink = document.getElementById('user-history-link');
        const adminManageBooksLink = document.getElementById('admin-managebooks-link');
        const adminBorrowRequestsLink = document.getElementById('admin-borrowrequests-link');
        const adminManageMembersLink = document.getElementById('admin-managemembers-link');

        const modal = document.getElementById('modal');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const modalCloseBtn = document.getElementById('modalCloseBtn');
        const logoutBtn = document.getElementById('logoutBtn');

        let currentLoginRole = 'user';
        let editBookId = null;
        let editMemberId = null;

        // --- Modal helpers ---
        function showModal(title, message, onCloseCallback) {
            modalTitle.textContent = title;
            modalMessage.textContent = message;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            modalCloseBtn.onclick = null;
            modalCloseBtn.onclick = () => {
                hideModal();
                if (onCloseCallback && typeof onCloseCallback === 'function') onCloseCallback();
            };
        }
        function hideModal() {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        // --- Auth ---
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const username = usernameInput.value.trim();
            const password = passwordInput.value.trim();
            const user = users.find((u) => u.username === username && u.password === password);

            if (!user) {
                loginMessage.textContent = 'Invalid username or password.';
                loginMessage.classList.remove('hidden');
                return;
            }
            if (currentLoginRole !== user.role) {
                loginMessage.textContent = `Invalid credentials for ${currentLoginRole} login.`;
                loginMessage.classList.remove('hidden');
                return;
            }
            loggedInUser = user;
            showDashboard();
        });

        switchRoleBtn.addEventListener('click', () => {
            if (currentLoginRole === 'user') {
                currentLoginRole = 'admin';
                loginTitle.textContent = 'Admin Login';
                switchRoleBtn.textContent = 'Switch to User Login';
            } else {
                currentLoginRole = 'user';
                loginTitle.textContent = 'User Login';
                switchRoleBtn.textContent = 'Switch to Admin Login';
            }
            usernameInput.value = '';
            passwordInput.value = '';
            loginMessage.classList.add('hidden');
        });

        function showDashboard() {
            loginPage.classList.add('hidden');
            mainDashboard.classList.remove('hidden');
            updateDashboardUI();
            renderPage('dashboard');
        }

        // --- Logout (frontend-only safe default) ---
        logoutBtn.addEventListener('click', () => {
            loggedInUser = null;
            mainDashboard.classList.add('hidden');
            loginPage.classList.remove('hidden');
            usernameInput.value = '';
            passwordInput.value = '';
            loginMessage.classList.add('hidden');
            currentLoginRole = 'user';
            loginTitle.textContent = 'User Login';
            switchRoleBtn.textContent = 'Switch to Admin Login';
        });

        // --- Navigation ---
        navLinks.forEach((link) => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const pageId = e.target.id.replace('nav-', '');
                renderPage(pageId);
            });
        });

        function hideAllPages() {
            const pages = [
                userDashboardPage,
                adminDashboardPage,
                browseBooksPage,
                myBorrowsPage,
                borrowHistoryPage,
                profilePage,
                manageBooksPage,
                borrowRequestsPage,
                manageMembersPage,
            ];
            pages.forEach((p) => p.classList.add('hidden'));
        }

        function renderPage(pageId) {
            if (!loggedInUser) return;
            checkForExpiredBorrows();
            hideAllPages();
            switch (pageId) {
                case 'dashboard':
                    if (loggedInUser.role === 'user') {
                        userDashboardPage.classList.remove('hidden');
                        renderUserDashboard();
                    } else {
                        adminDashboardPage.classList.remove('hidden');
                        renderAdminDashboard();
                    }
                    break;
                case 'browse':
                    browseBooksPage.classList.remove('hidden');
                    renderBrowseBooks();
                    break;
                case 'myborrows':
                    myBorrowsPage.classList.remove('hidden');
                    renderMyBorrows();
                    break;
                case 'history':
                    borrowHistoryPage.classList.remove('hidden');
                    renderBorrowHistory();
                    break;
                case 'profile':
                    profilePage.classList.remove('hidden');
                    renderProfile();
                    break;
                case 'managebooks':
                    manageBooksPage.classList.remove('hidden');
                    renderManageBooks();
                    break;
                case 'borrowrequests':
                    borrowRequestsPage.classList.remove('hidden');
                    renderBorrowRequests();
                    break;
                case 'managemembers':
                    manageMembersPage.classList.remove('hidden');
                    renderManageMembers();
                    break;
            }
        }

        function updateDashboardUI() {
            if (!loggedInUser) return;
            if (loggedInUser.role === 'user') {
                userMyBorrowsLink.classList.remove('hidden');
                userHistoryLink.classList.remove('hidden');
                adminManageBooksLink.classList.add('hidden');
                adminBorrowRequestsLink.classList.add('hidden');
                adminManageMembersLink.classList.add('hidden');
            } else {
                userMyBorrowsLink.classList.add('hidden');
                userHistoryLink.classList.add('hidden');
                adminManageBooksLink.classList.remove('hidden');
                adminBorrowRequestsLink.classList.remove('hidden');
                adminManageMembersLink.classList.remove('hidden');
            }
        }

        // --- Check for Expired Borrows ---
        function checkForExpiredBorrows() {
            let changed = false;
            const today = new Date().toISOString().slice(0, 10);
            borrowRequests.forEach((req) => {
                if (req.status === 'Approved' && req.dueDate < today) {
                    req.status = 'Expired';
                    changed = true;
                }
            });
            if (changed) {
                saveData();
            }
        }

        // --- Profile (Both roles) ---
        function initialsFromUsername(name) {
            if (!name) return 'U';
            return name.slice(0, 2).toUpperCase();
        }
        function renderProfile() {
            const avatar = document.getElementById('profileAvatar');
            const name = document.getElementById('profileUsername');
            const role = document.getElementById('profileRole');
            const nameInput = document.getElementById('profileUsernameInput');
            const roleInput = document.getElementById('profileRoleInput');
            avatar.textContent = initialsFromUsername(loggedInUser.username);
            name.textContent = loggedInUser.username;
            role.textContent = loggedInUser.role === 'admin' ? 'Administrator' : 'Member';
            nameInput.value = loggedInUser.username;
            roleInput.value = loggedInUser.role;
        }

        // --- User Dashboard ---
        function renderUserDashboard() {
            const userWelcome = document.getElementById('userWelcome');
            userWelcome.innerHTML = `<h2 class="text-2xl font-semibold text-gray-800">Welcome, ${loggedInUser.username}!</h2>`;

            const approvedBorrowsList = document.getElementById('approvedBorrowsList');
            const pendingRequestsList = document.getElementById('pendingRequestsList');
            approvedBorrowsList.innerHTML = '';
            pendingRequestsList.innerHTML = '';

            const userRequests = borrowRequests.filter((req) => req.userId === loggedInUser.id);
            const approved = userRequests.filter((req) => req.status === 'Approved');
            const pending = userRequests.filter((req) => req.status === 'Pending');

            if (approved.length > 0) {
                approved.forEach((req) => {
                    const book = books.find((b) => b.id === req.bookId);
                    approvedBorrowsList.innerHTML += `<li class="p-3 bg-gray-50 rounded-lg">${book.title} (Due: ${req.dueDate})</li>`;
                });
            } else {
                approvedBorrowsList.innerHTML = '<li class="text-gray-500">No approved borrows yet.</li>';
            }
            if (pending.length > 0) {
                pending.forEach((req) => {
                    const book = books.find((b) => b.id === req.bookId);
                    pendingRequestsList.innerHTML += `<li class="p-3 bg-gray-50 rounded-lg">${book.title} (Requested: ${req.requestDate})</li>`;
                });
            } else {
                pendingRequestsList.innerHTML = '<li class="text-gray-500">No pending requests.</li>';
            }
        }

        // --- Admin Dashboard ---
        function renderAdminDashboard() {
            document.getElementById('stat-total-books').textContent = books.length;
            document.getElementById('stat-total-members').textContent = users.length;
            document.getElementById('stat-pending-requests').textContent = borrowRequests.filter((req) => req.status === 'Pending').length;
            document.getElementById('quick-manage-books').onclick = () => renderPage('managebooks');
            document.getElementById('quick-view-requests').onclick = () => renderPage('borrowrequests');
        }

        // Helper to calculate available copies
        function getAvailableCopies(bookId) {
            const book = books.find(b => b.id === bookId);
            if (!book) return 0;
            const approvedCount = borrowRequests.filter(req => req.bookId === bookId && req.status === 'Approved').length;
            return Math.max(0, book.total_copies - approvedCount);
        }

        // --- Browse Books (shared) ---
        function renderBrowseBooks(filteredBooks = books) {
            const bookListContainer = document.getElementById('bookListContainer');
            const browseCategorySelect = document.getElementById('browse-category');

            if (browseCategorySelect.options.length === 1) {
                categories.forEach((cat) => {
                    const option = document.createElement('option');
                    option.value = cat;
                    option.textContent = cat;
                    browseCategorySelect.appendChild(option);
                });
            }

            bookListContainer.innerHTML = '';
            if (filteredBooks.length === 0) {
                bookListContainer.innerHTML = '<p class="text-gray-500 text-center col-span-full">No books found matching your criteria.</p>';
                return;
            }

            filteredBooks.forEach((book) => {
                const availableCopies = getAvailableCopies(book.id);
                const bookCard = document.createElement('div');
                bookCard.className = 'card bg-white rounded-2xl p-6 shadow-md border border-gray-200 flex flex-col items-center text-center';
                bookCard.innerHTML = `
                    <img src="${book.coverImage}" alt="${book.title} cover" class="rounded-lg mb-4 w-full h-auto object-cover max-w-[150px]"/>
                    <h3 class="font-bold text-lg text-gray-800">${book.title}</h3>
                    <p class="text-sm text-gray-500 mb-2">by ${book.author}</p>
                    <p class="font-semibold mb-4 ${availableCopies > 0 ? 'text-green-600' : 'text-red-600'}">Available Copies: ${availableCopies}</p>
                    ${loggedInUser.role === 'user'
                        ? `<button class="borrow-btn bg-blue-600 text-white font-semibold py-2 px-4 rounded-xl hover:bg-blue-700 transition duration-300 w-full" data-book-id="${book.id}" ${availableCopies <= 0 ? 'disabled' : ''}>Borrow Request</button>`
                        : ''}
                `;
                bookListContainer.appendChild(bookCard);
            });

            document.querySelectorAll('.borrow-btn').forEach((button) => {
                button.addEventListener('click', (e) => {
                    const bookId = parseInt(e.target.dataset.bookId);
                    const isAlreadyRequested = borrowRequests.some(
                        (req) => req.userId === loggedInUser.id && req.bookId === bookId && req.status === 'Pending'
                    );
                    if (isAlreadyRequested) {
                        showModal('Request Failed', 'You already have a pending request for this book.');
                        return;
                    }
                    const newRequest = {
                        id: borrowRequests.length + 1,
                        userId: loggedInUser.id,
                        bookId: bookId,
                        requestDate: new Date().toISOString().slice(0, 10),
                        status: 'Pending',
                    };
                    borrowRequests.push(newRequest);
                    saveData();
                    showModal('Request Sent', 'Your borrow request has been sent to the admin for approval.');
                    renderBrowseBooks(filterBooks());
                });
            });
        }

        function filterBooks() {
            const searchQuery = document.getElementById('browse-search').value.toLowerCase();
            const categoryFilter = document.getElementById('browse-category').value;
            return books.filter((book) => {
                const matchesSearch =
                    book.title.toLowerCase().includes(searchQuery) ||
                    book.author.toLowerCase().includes(searchQuery);
                const matchesCategory = categoryFilter === 'all' || book.category === categoryFilter;
                return matchesSearch && matchesCategory;
            });
        }
        document.getElementById('browse-search').addEventListener('input', () => {
            renderBrowseBooks(filterBooks());
        });
        document.getElementById('browse-category').addEventListener('change', () => {
            renderBrowseBooks(filterBooks());
        });

        // --- My Borrows (User) ---
        function renderMyBorrows() {
            myBorrowsContainer.innerHTML = '';
            const userBorrows = borrowRequests.filter((req) => req.userId === loggedInUser.id && (req.status === 'Approved' || req.status === 'Pending'));
            if (userBorrows.length === 0) {
                myBorrowsContainer.innerHTML = '<p class="text-gray-500 text-center col-span-full">You have no active borrow requests or borrowed books.</p>';
                return;
            }
            userBorrows.forEach((req) => {
                const book = books.find((b) => b.id === req.bookId);
                const borrowCard = document.createElement('div');
                borrowCard.className = 'card bg-white rounded-2xl p-6 shadow-md border border-gray-200 flex flex-col items-center text-center';
                let statusText, statusColor, details;
                if (req.status === 'Approved') {
                    statusText = 'Approved';
                    statusColor = 'bg-green-200 text-green-800';
                    details = `<p class="text-sm text-gray-500 mb-2">Requested: ${req.requestDate}</p><p class="text-sm text-gray-500 mb-4">Due: ${req.dueDate}</p><button class="bg-gray-800 text-white font-semibold py-3 rounded-xl hover:bg-black transition duration-300 w-full view-pdf-btn" data-book-id="${book.id}">View Book PDF</button>`;
                } else if (req.status === 'Pending') {
                    statusText = 'Pending Request';
                    statusColor = 'bg-yellow-200 text-yellow-800';
                    details = `<p class="text-sm text-gray-500 mb-2">Requested: ${req.requestDate}</p>`;
                }
                borrowCard.innerHTML = `
                    <img src="${book.coverImage}" alt="${book.title} cover" class="rounded-lg mb-4 w-full h-auto object-cover max-w-[150px]" />
                    <div class="flex flex-col items-center">
                        <h3 class="font-bold text-lg text-gray-800">${book.title}</h3>
                        <div class="px-2 py-1 rounded-full text-xs font-semibold mt-2 ${statusColor}">${statusText}</div>
                    </div>
                    <div class="mt-4 text-center w-full">${details}</div>
                `;
                myBorrowsContainer.appendChild(borrowCard);
            });
            document.querySelectorAll('.view-pdf-btn').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    const bookId = e.target.dataset.bookId;
                    const book = books.find((b) => b.id === parseInt(bookId));
                    if (book && book.pdfLink) window.open(book.pdfLink, '_blank');
                });
            });
        }

        // --- Borrow History (User) ---
        function renderBorrowHistory() {
            borrowHistoryContainer.innerHTML = '';
            const userHistory = borrowRequests.filter((req) => req.userId === loggedInUser.id && (req.status === 'Expired' || req.status === 'Rejected'));
            if (userHistory.length === 0) {
                borrowHistoryContainer.innerHTML = '<p class="text-gray-500 text-center col-span-full">You have no borrow history.</p>';
                return;
            }
            userHistory.forEach((req) => {
                const book = books.find((b) => b.id === req.bookId);
                const borrowCard = document.createElement('div');
                borrowCard.className = 'card bg-white rounded-2xl p-6 shadow-md border border-gray-200 flex flex-col items-center text-center';
                let statusText, statusColor, details;
                if (req.status === 'Expired') {
                    statusText = 'Expired';
                    statusColor = 'bg-gray-200 text-gray-800';
                    details = `<p class="text-sm text-gray-500 mb-2">Requested: ${req.requestDate}</p><p class="text-sm text-gray-500 mb-4">Due: ${req.dueDate}</p>`;
                } else if (req.status === 'Rejected') {
                    statusText = 'Rejected';
                    statusColor = 'bg-red-200 text-red-800';
                    details = `<p class="text-sm text-gray-500 mb-2">Requested: ${req.requestDate}</p>`;
                }
                borrowCard.innerHTML = `
                    <img src="${book.coverImage}" alt="${book.title} cover" class="rounded-lg mb-4 w-full h-auto object-cover max-w-[150px]" />
                    <div class="flex flex-col items-center">
                        <h3 class="font-bold text-lg text-gray-800">${book.title}</h3>
                        <div class="px-2 py-1 rounded-full text-xs font-semibold mt-2 ${statusColor}">${statusText}</div>
                    </div>
                    <div class="mt-4 text-center w-full">${details}</div>
                `;
                borrowHistoryContainer.appendChild(borrowCard);
            });
        }

        // --- Manage Books (Admin) ---
        function renderManageBooks() {
            const manageBooksList = document.getElementById('manageBooksList');
            manageBooksList.innerHTML = '';
            books.forEach((book) => {
                const availableCopies = getAvailableCopies(book.id);
                const bookCard = document.createElement('div');
                bookCard.className = 'card bg-white rounded-2xl p-6 shadow-md border border-gray-200 flex flex-col items-center text-center';
                bookCard.innerHTML = `
                    <img src="${book.coverImage}" alt="${book.title} cover" class="rounded-lg mb-4 w-full h-auto object-cover max-w-[150px]" />
                    <h3 class="font-bold text-lg text-gray-800">${book.title}</h3>
                    <p class="text-sm text-gray-500 mb-2">by ${book.author}</p>
                    <p class="text-sm text-gray-500 mb-2">Total Copies: ${book.total_copies}</p>
                    <p class="font-semibold mb-4 ${availableCopies > 0 ? 'text-green-600' : 'text-red-600'}">Available Copies: ${availableCopies}</p>
                    <div class="flex gap-2 w-full">
                        <button class="edit-book-btn bg-blue-500 text-white font-medium py-1 px-3 rounded-lg hover:bg-blue-600 transition-colors duration-200 flex-1" data-book-id="${book.id}">Edit</button>
                        <button class="delete-book-btn bg-red-500 text-white font-medium py-1 px-3 rounded-lg hover:bg-red-600 transition-colors duration-200 flex-1" data-book-id="${book.id}">Delete</button>
                    </div>
                `;
                manageBooksList.appendChild(bookCard);
            });

            const addBookForm = document.getElementById('addBookForm');
            const bookFormTitle = document.getElementById('bookFormTitle');
            const saveBookBtn = document.getElementById('saveBookBtn');
            document.getElementById('addBookBtn').onclick = () => {
                editBookId = null;
                bookFormTitle.textContent = 'Add New Book';
                saveBookBtn.textContent = 'Save Book';
                document.getElementById('book-title').value = '';
                document.getElementById('book-author').value = '';
                document.getElementById('book-desc').value = '';
                document.getElementById('book-category').value = '';
                document.getElementById('book-image').value = '';
                document.getElementById('book-pdf').value = '';
                document.getElementById('book-copies').value = '';
                addBookForm.classList.remove('hidden');
            };
            document.getElementById('cancelBookBtn').onclick = () => {
                addBookForm.classList.add('hidden');
                editBookId = null;
            };

            saveBookBtn.onclick = () => {
                const title = document.getElementById('book-title').value.trim();
                const author = document.getElementById('book-author').value.trim();
                const description = document.getElementById('book-desc').value.trim();
                const category = document.getElementById('book-category').value.trim();
                const coverImage = document.getElementById('book-image').value.trim() || 'https://placehold.co/200x300';
                const pdfLink = document.getElementById('book-pdf').value.trim();
                const copies = parseInt(document.getElementById('book-copies').value);

                if (!title || !author || !category || !pdfLink || isNaN(copies) || copies < 1) {
                    showModal('Error', 'Please fill in all required fields (Title, Author, Category, PDF URL, Number of Copies >=1).');
                    return;
                }

                if (editBookId) {
                    const book = books.find(b => b.id === editBookId);
                    if (book) {
                        if (books.some((b) => b.id !== editBookId && b.title.toLowerCase() === title.toLowerCase())) {
                            showModal('Error', 'A book with this title already exists.');
                            return;
                        }
                        book.title = title;
                        book.author = author;
                        book.description = description;
                        book.category = category;
                        book.coverImage = coverImage;
                        book.pdfLink = pdfLink;
                        book.total_copies = copies;
                        saveData();
                        showModal('Success', 'Book has been updated!', () => {
                            renderManageBooks();
                            renderAdminDashboard();
                            renderBrowseBooks();
                        });
                    }
                } else {
                    if (books.some((b) => b.title.toLowerCase() === title.toLowerCase())) {
                        showModal('Error', 'A book with this title already exists.');
                        return;
                    }
                    const newBook = {
                        id: books.length + 1,
                        title,
                        author,
                        description,
                        category,
                        coverImage,
                        pdfLink,
                        total_copies: copies,
                    };
                    books.push(newBook);
                    saveData();
                    showModal('Success', 'New book has been added!', () => {
                        renderManageBooks();
                        renderAdminDashboard();
                        renderBrowseBooks();
                    });
                }
                categories = [...new Set(books.map((b) => b.category))];
                addBookForm.classList.add('hidden');
                editBookId = null;
            };

            document.querySelectorAll('.edit-book-btn').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    const bookId = parseInt(e.target.dataset.bookId);
                    const book = books.find(b => b.id === bookId);
                    if (book) {
                        editBookId = bookId;
                        bookFormTitle.textContent = 'Edit Book';
                        saveBookBtn.textContent = 'Update Book';
                        document.getElementById('book-title').value = book.title;
                        document.getElementById('book-author').value = book.author;
                        document.getElementById('book-desc').value = book.description;
                        document.getElementById('book-category').value = book.category;
                        document.getElementById('book-image').value = book.coverImage;
                        document.getElementById('book-pdf').value = book.pdfLink;
                        document.getElementById('book-copies').value = book.total_copies;
                        addBookForm.classList.remove('hidden');
                    }
                });
            });

            document.querySelectorAll('.delete-book-btn').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    const bookId = parseInt(e.target.dataset.bookId);
                    const book = books.find(b => b.id === bookId);
                    if (confirm(`Are you sure you want to delete "${book.title}"?`)) {
                        books = books.filter(b => b.id !== bookId);
                        borrowRequests = borrowRequests.filter(req => req.bookId !== bookId);
                        categories = [...new Set(books.map((b) => b.category))];
                        saveData();
                        showModal('Success', 'Book has been deleted.', () => {
                            renderManageBooks();
                            renderAdminDashboard();
                            renderBrowseBooks();
                        });
                    }
                });
            });
        }

        // --- Borrow Requests (Admin) ---
        function renderBorrowRequests() {
            const requestsTableBody = document.getElementById('requestsTableBody');
            requestsTableBody.innerHTML = '';
            const pendingRequests = borrowRequests.filter((req) => req.status === 'Pending');
            if (pendingRequests.length === 0) {
                requestsTableBody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-gray-500">No pending requests.</td></tr>';
                return;
            }
            pendingRequests.forEach((req) => {
                const book = books.find((b) => b.id === req.bookId);
                const user = users.find((u) => u.id === req.userId);
                const row = document.createElement('tr');
                row.className = 'border-b border-gray-100';
                row.innerHTML = `
                    <td class="py-3 px-4">${book.title}</td>
                    <td class="py-3 px-4">${user.username}</td>
                    <td class="py-3 px-4">${req.requestDate}</td>
                    <td class="py-3 px-4 space-x-2">
                        <button class="approve-btn bg-green-500 text-white font-medium py-1 px-3 rounded-lg hover:bg-green-600 transition-colors duration-200" data-request-id="${req.id}">Approve</button>
                        <button class="reject-btn bg-red-500 text-white font-medium py-1 px-3 rounded-lg hover:bg-red-600 transition-colors duration-200" data-request-id="${req.id}">Reject</button>
                    </td>
                `;
                requestsTableBody.appendChild(row);
            });

            document.querySelectorAll('.approve-btn').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    const requestId = parseInt(e.target.dataset.requestId);
                    const request = borrowRequests.find((r) => r.id === requestId);
                    if (request) {
                        const dueDate = window.prompt('Enter due date (YYYY-MM-DD):');
                        if (!dueDate || !/^\d{4}-\d{2}-\d{2}$/.test(dueDate)) {
                            showModal('Error', 'Invalid due date format. Use YYYY-MM-DD.');
                            return;
                        }
                        const availableCopies = getAvailableCopies(request.bookId);
                        if (availableCopies <= 0) {
                            showModal('Cannot Approve', 'No copies available.');
                            return;
                        }
                        request.status = 'Approved';
                        request.dueDate = dueDate;
                        saveData();
                        const book = books.find((b) => b.id === request.bookId);
                        showModal('Request Approved', `The borrow request for "${book.title}" has been approved with due date ${dueDate}.`, () => {
                            renderBorrowRequests();
                            renderAdminDashboard();
                        });
                    }
                });
            });
            document.querySelectorAll('.reject-btn').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    const requestId = parseInt(e.target.dataset.requestId);
                    const request = borrowRequests.find((r) => r.id === requestId);
                    if (request) {
                        request.status = 'Rejected';
                        saveData();
                        const book = books.find((b) => b.id === request.bookId);
                        showModal('Request Rejected', `The borrow request for "${book.title}" has been rejected.`, () => {
                            renderBorrowRequests();
                            renderAdminDashboard();
                        });
                    }
                });
            });
        }

        // --- Manage Members (Admin) ---
        function renderManageMembers() {
            const membersTableBody = document.getElementById('membersTableBody');
            membersTableBody.innerHTML = '';
            users.forEach((user) => {
                const row = document.createElement('tr');
                row.className = 'border-b border-gray-100';
                row.innerHTML = `
                    <td class="py-3 px-4">${user.username}</td>
                    <td class="py-3 px-4">${user.phone}</td>
                    <td class="py-3 px-4">${user.role}</td>
                    <td class="py-3 px-4 space-x-2">
                        <button class="edit-member-btn bg-blue-500 text-white font-medium py-1 px-3 rounded-lg hover:bg-blue-600 transition-colors duration-200" data-user-id="${user.id}">Edit</button>
                        <button class="delete-member-btn bg-red-500 text-white font-medium py-1 px-3 rounded-lg hover:bg-red-600 transition-colors duration-200" data-user-id="${user.id}">Remove</button>
                        ${user.role === 'user' ? `<button class="promote-btn bg-purple-500 text-white font-medium py-1 px-3 rounded-lg hover:bg-purple-600 transition-colors duration-200" data-user-id="${user.id}">Promote to Admin</button>` : ''}
                    </td>
                `;
                membersTableBody.appendChild(row);
            });

            const addMemberForm = document.getElementById('addMemberForm');
            const memberFormTitle = document.getElementById('memberFormTitle');
            const saveMemberBtn = document.getElementById('saveMemberBtn');
            document.getElementById('addMemberBtn').onclick = () => {
                editMemberId = null;
                memberFormTitle.textContent = 'Add New Member';
                saveMemberBtn.textContent = 'Save Member';
                document.getElementById('member-username').value = '';
                document.getElementById('member-phone').value = '';
                document.getElementById('member-password').value = '';
                addMemberForm.classList.remove('hidden');
            };
            document.getElementById('cancelMemberBtn').onclick = () => {
                addMemberForm.classList.add('hidden');
                editMemberId = null;
            };

            saveMemberBtn.onclick = () => {
                const username = document.getElementById('member-username').value.trim();
                const phone = document.getElementById('member-phone').value.trim();
                const password = document.getElementById('member-password').value.trim();

                if (!username || !phone || !password) {
                    showModal('Error', 'Please fill in all required fields.');
                    return;
                }
                if (!/^\d{10}$/.test(phone)) {
                    showModal('Error', 'Phone number must be exactly 10 digits.');
                    return;
                }

                if (editMemberId) {
                    const user = users.find(u => u.id === editMemberId);
                    if (user) {
                        if (users.some((u) => u.id !== editMemberId && u.username === username)) {
                            showModal('Error', 'Username already exists.');
                            return;
                        }
                        user.username = username;
                        user.phone = phone;
                        user.password = password;
                        saveData();
                        showModal('Success', 'Member has been updated!', () => {
                            renderManageMembers();
                            renderAdminDashboard();
                        });
                    }
                } else {
                    if (users.some((u) => u.username === username)) {
                        showModal('Error', 'Username already exists.');
                        return;
                    }
                    const newUser = {
                        id: users.length + 1,
                        username,
                        phone,
                        password,
                        role: 'user',
                    };
                    users.push(newUser);
                    saveData();
                    showModal('Success', 'New member has been added!', () => {
                        renderManageMembers();
                        renderAdminDashboard();
                    });
                }
                addMemberForm.classList.add('hidden');
                editMemberId = null;
            };

            document.querySelectorAll('.edit-member-btn').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    const userId = parseInt(e.target.dataset.userId);
                    const user = users.find(u => u.id === userId);
                    if (user) {
                        editMemberId = userId;
                        memberFormTitle.textContent = 'Edit Member';
                        saveMemberBtn.textContent = 'Update Member';
                        document.getElementById('member-username').value = user.username;
                        document.getElementById('member-phone').value = user.phone;
                        document.getElementById('member-password').value = user.password;
                        addMemberForm.classList.remove('hidden');
                    }
                });
            });

            document.querySelectorAll('.delete-member-btn').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    const userId = parseInt(e.target.dataset.userId);
                    const user = users.find(u => u.id === userId);
                    if (confirm(`Are you sure you want to remove "${user.username}"?`)) {
                        users = users.filter(u => u.id !== userId);
                        borrowRequests = borrowRequests.filter(req => req.userId !== userId);
                        saveData();
                        showModal('Success', 'Member has been removed.', () => {
                            renderManageMembers();
                            renderAdminDashboard();
                        });
                    }
                });
            });

            document.querySelectorAll('.promote-btn').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    const userId = parseInt(e.target.dataset.userId);
                    const userToPromote = users.find((u) => u.id === userId);
                    if (userToPromote) {
                        userToPromote.role = 'admin';
                        saveData();
                        showModal('Success', `${userToPromote.username} has been promoted to Admin.`, () => {
                            renderManageMembers();
                            updateDashboardUI();
                        });
                    }
                });
            });
        }
    </script>
</body>
</html>

<script type="module">
  // Import Firebase SDK
  import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.3/firebase-app.js";
  import { getAuth } from "https://www.gstatic.com/firebasejs/10.12.3/firebase-auth.js";

  const firebaseConfig = {
    apiKey: "AIzaSyDxxxxxx",
    authDomain: "your-project-id.firebaseapp.com",
    projectId: "your-project-id",
    storageBucket: "your-project-id.appspot.com",
    messagingSenderId: "1234567890",
    appId: "1:1234567890:web:abcdef12345"
  };

  const app = initializeApp(firebaseConfig);
  const auth = getAuth(app);
</script>