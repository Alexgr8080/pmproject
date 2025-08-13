<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Team Collaboration Platform - Dr. Ahmed Al-Sa'di</title>
    
    <!-- CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .chat-container {
            height: 400px;
            overflow-y: auto;
            scroll-behavior: smooth;
        }
        
        .message-bubble {
            max-width: 70%;
            word-wrap: break-word;
        }
        
        .message-sent {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 18px 18px 4px 18px;
            margin-left: auto;
        }
        
        .message-received {
            background: #f3f4f6;
            color: #374151;
            border-radius: 18px 18px 18px 4px;
            margin-right: auto;
        }
        
        .online-indicator {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .sidebar {
            min-height: calc(100vh - 80px);
            background: linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%);
        }
        
        .main-content {
            min-height: calc(100vh - 80px);
        }
        
        .tab-button {
            transition: all 0.3s ease;
            position: relative;
        }
        
        .tab-button.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: translateX(4px);
        }
        
        .tab-button:before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            transition: all 0.3s ease;
        }
        
        .tab-button.active:before {
            width: 4px;
            height: 100%;
        }
        
        .card-hover {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .role-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .role-admin { background: #fef3c7; color: #92400e; }
        .role-manager { background: #dbeafe; color: #1e40af; }
        .role-member { background: #dcfce7; color: #166534; }
        .role-guest { background: #e5e7eb; color: #374151; }
        
        .priority-high { border-left: 4px solid #ef4444; }
        .priority-medium { border-left: 4px solid #f59e0b; }
        .priority-low { border-left: 4px solid #10b981; }
        
        .status-todo { background: linear-gradient(135deg, #fef3c7, #fde68a); }
        .status-progress { background: linear-gradient(135deg, #dbeafe, #bfdbfe); }
        .status-review { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); }
        .status-done { background: linear-gradient(135deg, #dcfce7, #bbf7d0); }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            padding: 16px 24px;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            transform: translateX(400px);
            transition: all 0.3s ease;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification.success { background: linear-gradient(135deg, #10b981, #059669); }
        .notification.warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .notification.error { background: linear-gradient(135deg, #ef4444, #dc2626); }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            color: white;
        }
        
        .avatar-sm { width: 32px; height: 32px; font-size: 12px; }
        .avatar-lg { width: 48px; height: 48px; font-size: 16px; }
        
        .file-upload-zone {
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            padding: 40px 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .file-upload-zone.dragover {
            border-color: #667eea;
            background: #f0f4ff;
        }
        
        .meeting-card {
            position: relative;
            overflow: hidden;
        }
        
        .meeting-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b-2 border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <img src="https://nzqri.co.nz/wp-content/uploads/2023/05/ahmed-300x300.webp" 
                         alt="Dr. Ahmed Al-Sa'di" class="w-12 h-12 rounded-full object-cover">
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Dr. Ahmed Al-Sa'di</h1>
                        <p class="text-sm text-gray-600">Advanced Team Collaboration Platform</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <button class="p-2 rounded-full bg-gray-100 hover:bg-gray-200 transition-colors" id="notificationBtn">
                            <i class="fas fa-bell text-gray-600"></i>
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs" id="notificationBadge">3</span>
                        </button>
                    </div>
                    
                    <div class="relative">
                        <button class="flex items-center space-x-2 p-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors" id="userMenuBtn">
                            <div class="avatar avatar-sm" style="background: linear-gradient(135deg, #667eea, #764ba2);">DA</div>
                            <span class="text-sm font-medium text-gray-700">Dr. Ahmed</span>
                            <i class="fas fa-chevron-down text-gray-500 text-xs"></i>
                        </button>
                        
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border hidden" id="userMenu">
                            <div class="py-1">
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile Settings</a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Team Settings</a>
                                <div class="border-t border-gray-100"></div>
                                <a href="#" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Sign Out</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 sidebar border-r border-gray-200">
            <nav class="p-4">
                <div class="space-y-2">
                    <button class="tab-button w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-left active" data-tab="dashboard">
                        <i class="fas fa-tachometer-alt text-lg"></i>
                        <span class="font-medium">Dashboard</span>
                    </button>
                    
                    <button class="tab-button w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-left text-gray-600 hover:bg-gray-200" data-tab="tasks">
                        <i class="fas fa-tasks text-lg"></i>
                        <span class="font-medium">Tasks</span>
                        <span class="ml-auto bg-blue-100 text-blue-600 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold" id="taskCount">8</span>
                    </button>
                    
                    <button class="tab-button w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-left text-gray-600 hover:bg-gray-200" data-tab="team">
                        <i class="fas fa-users text-lg"></i>
                        <span class="font-medium">Team</span>
                        <div class="ml-auto flex items-center">
                            <div class="online-indicator"></div>
                            <span class="text-xs text-gray-500" id="onlineCount">12</span>
                        </div>
                    </button>
                    
                    <button class="tab-button w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-left text-gray-600 hover:bg-gray-200" data-tab="messages">
                        <i class="fas fa-comments text-lg"></i>
                        <span class="font-medium">Messages</span>
                        <span class="ml-auto bg-green-100 text-green-600 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold" id="messageCount">5</span>
                    </button>
                    
                    <button class="tab-button w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-left text-gray-600 hover:bg-gray-200" data-tab="meetings">
                        <i class="fas fa-calendar-alt text-lg"></i>
                        <span class="font-medium">Meetings</span>
                        <span class="ml-auto bg-purple-100 text-purple-600 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold" id="meetingCount">3</span>
                    </button>
                    
                    <button class="tab-button w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-left text-gray-600 hover:bg-gray-200" data-tab="documents">
                        <i class="fas fa-file-alt text-lg"></i>
                        <span class="font-medium">Documents</span>
                    </button>
                    
                    <button class="tab-button w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-left text-gray-600 hover:bg-gray-200" data-tab="analytics">
                        <i class="fas fa-chart-bar text-lg"></i>
                        <span class="font-medium">Analytics</span>
                    </button>
                </div>
                
                <div class="mt-8 p-4 bg-white rounded-lg shadow-sm">
                    <h3 class="font-semibold text-gray-800 mb-2">Quick Actions</h3>
                    <div class="space-y-2">
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors" onclick="openModal('addTaskModal')">
                            <i class="fas fa-plus mr-2"></i>New Task
                        </button>
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors" onclick="openModal('scheduleMeetingModal')">
                            <i class="fas fa-calendar-plus mr-2"></i>Schedule Meeting
                        </button>
                        <button class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors" onclick="openModal('inviteUserModal')">
                            <i class="fas fa-user-plus mr-2"></i>Invite User
                        </button>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 main-content p-6">
            <!-- Dashboard Tab -->
            <div id="dashboard" class="tab-content">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Team Dashboard</h2>
                    <p class="text-gray-600">Welcome back, Dr. Ahmed! Here's what's happening with your team today.</p>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Active Projects</p>
                                <p class="text-3xl font-bold text-gray-800" id="activeProjects">12</p>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-full">
                                <i class="fas fa-project-diagram text-blue-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center text-sm">
                            <span class="text-green-600 font-medium">↑ 8%</span>
                            <span class="text-gray-500 ml-1">from last month</span>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Team Members</p>
                                <p class="text-3xl font-bold text-gray-800" id="teamMembers">24</p>
                            </div>
                            <div class="bg-green-100 p-3 rounded-full">
                                <i class="fas fa-users text-green-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center text-sm">
                            <span class="text-green-600 font-medium">↑ 12%</span>
                            <span class="text-gray-500 ml-1">from last month</span>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Completed Tasks</p>
                                <p class="text-3xl font-bold text-gray-800" id="completedTasks">156</p>
                            </div>
                            <div class="bg-purple-100 p-3 rounded-full">
                                <i class="fas fa-check-circle text-purple-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center text-sm">
                            <span class="text-green-600 font-medium">↑ 23%</span>
                            <span class="text-gray-500 ml-1">from last month</span>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Team Efficiency</p>
                                <p class="text-3xl font-bold text-gray-800">94%</p>
                            </div>
                            <div class="bg-yellow-100 p-3 rounded-full">
                                <i class="fas fa-chart-line text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center text-sm">
                            <span class="text-green-600 font-medium">↑ 5%</span>
                            <span class="text-gray-500 ml-1">from last month</span>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Team Performance</h3>
                        <div style="height: 300px;">
                            <canvas id="performanceChart"></canvas>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Task Distribution</h3>
                        <div style="height: 300px;">
                            <canvas id="taskDistributionChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Activity</h3>
                    <div class="space-y-4" id="recentActivity">
                        <!-- Activity items will be populated here -->
                    </div>
                </div>
            </div>

            <!-- Tasks Tab -->
            <div id="tasks" class="tab-content hidden">
                <div class="mb-8">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-3xl font-bold text-gray-800 mb-2">Task Management</h2>
                            <p class="text-gray-600">Manage and track all team tasks efficiently</p>
                        </div>
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors" onclick="openModal('addTaskModal')">
                            <i class="fas fa-plus mr-2"></i>Add New Task
                        </button>
                    </div>
                </div>

                <!-- Task Filters -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6">
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex items-center space-x-2">
                            <label class="text-sm font-medium text-gray-700">Status:</label>
                            <select class="border border-gray-300 rounded-lg px-3 py-2 text-sm" id="statusFilter">
                                <option value="all">All Status</option>
                                <option value="todo">To Do</option>
                                <option value="progress">In Progress</option>
                                <option value="review">In Review</option>
                                <option value="done">Done</option>
                            </select>
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            <label class="text-sm font-medium text-gray-700">Priority:</label>
                            <select class="border border-gray-300 rounded-lg px-3 py-2 text-sm" id="priorityFilter">
                                <option value="all">All Priority</option>
                                <option value="high">High</option>
                                <option value="medium">Medium</option>
                                <option value="low">Low</option>
                            </select>
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            <label class="text-sm font-medium text-gray-700">Assignee:</label>
                            <select class="border border-gray-300 rounded-lg px-3 py-2 text-sm" id="assigneeFilter">
                                <option value="all">All Members</option>
                            </select>
                        </div>
                        
                        <button class="ml-auto bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors" onclick="clearFilters()">
                            <i class="fas fa-times mr-2"></i>Clear Filters
                        </button>
                    </div>
                </div>

                <!-- Task Board -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                        <h3 class="font-semibold text-gray-800 mb-4 flex items-center">
                            <div class="w-3 h-3 bg-gray-400 rounded-full mr-3"></div>
                            To Do
                            <span class="ml-auto text-sm text-gray-500" id="todoCount">4</span>
                        </h3>
                        <div class="space-y-3" id="todoTasks">
                            <!-- Tasks will be populated here -->
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                        <h3 class="font-semibold text-gray-800 mb-4 flex items-center">
                            <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                            In Progress
                            <span class="ml-auto text-sm text-gray-500" id="progressCount">6</span>
                        </h3>
                        <div class="space-y-3" id="progressTasks">
                            <!-- Tasks will be populated here -->
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                        <h3 class="font-semibold text-gray-800 mb-4 flex items-center">
                            <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                            In Review
                            <span class="ml-auto text-sm text-gray-500" id="reviewCount">3</span>
                        </h3>
                        <div class="space-y-3" id="reviewTasks">
                            <!-- Tasks will be populated here -->
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                        <h3 class="font-semibold text-gray-800 mb-4 flex items-center">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                            Done
                            <span class="ml-auto text-sm text-gray-500" id="doneCount">12</span>
                        </h3>
                        <div class="space-y-3" id="doneTasks">
                            <!-- Tasks will be populated here -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Tab -->
            <div id="team" class="tab-content hidden">
                <div class="mb-8">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-3xl font-bold text-gray-800 mb-2">Team Management</h2>
                            <p class="text-gray-600">Manage your team members, roles, and permissions</p>
                        </div>
                        <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors" onclick="openModal('inviteUserModal')">
                            <i class="fas fa-user-plus mr-2"></i>Invite Member
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Team Members List -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Team Members</h3>
                            <div class="space-y-4" id="teamMembersList">
                                <!-- Team members will be populated here -->
                            </div>
                        </div>
                    </div>

                    <!-- Team Stats -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Team Overview</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Total Members</span>
                                    <span class="font-semibold text-gray-800">24</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Online Now</span>
                                    <span class="font-semibold text-green-600">12</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Administrators</span>
                                    <span class="font-semibold text-gray-800">3</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Pending Invites</span>
                                    <span class="font-semibold text-yellow-600">2</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Role Distribution</h3>
                            <div style="height: 200px;">
                                <canvas id="roleDistributionChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Messages Tab -->
            <div id="messages" class="tab-content hidden">
                <div class="mb-8">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-3xl font-bold text-gray-800 mb-2">Team Messages</h2>
                            <p class="text-gray-600">Real-time communication with your team</p>
                        </div>
                        <button class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-colors" onclick="startNewConversation()">
                            <i class="fas fa-plus mr-2"></i>New Chat
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 h-96">
                    <!-- Chat List -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                        <h3 class="font-semibold text-gray-800 mb-4">Conversations</h3>
                        <div class="space-y-2" id="chatList">
                            <!-- Chat list items will be populated here -->
                        </div>
                    </div>

                    <!-- Chat Area -->
                    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 flex flex-col">
                        <div class="p-4 border-b border-gray-100">
                            <div class="flex items-center space-x-3">
                                <div class="avatar avatar-sm" style="background: linear-gradient(135deg, #10b981, #059669);">SM</div>
                                <div>
                                    <h4 class="font-semibold text-gray-800">Sarah Mitchell</h4>
                                    <p class="text-sm text-gray-500">
                                        <div class="online-indicator"></div>
                                        Online
                                    </p>
                                </div>
                                <div class="ml-auto">
                                    <button class="p-2 hover:bg-gray-100 rounded-lg">
                                        <i class="fas fa-video text-gray-600"></i>
                                    </button>
                                    <button class="p-2 hover:bg-gray-100 rounded-lg">
                                        <i class="fas fa-phone text-gray-600"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="flex-1 chat-container p-4" id="chatMessages">
                            <!-- Messages will be populated here -->
                        </div>

                        <div class="p-4 border-t border-gray-100">
                            <div class="flex items-center space-x-3">
                                <button class="p-2 hover:bg-gray-100 rounded-lg">
                                    <i class="fas fa-paperclip text-gray-600"></i>
                                </button>
                                <div class="flex-1 relative">
                                    <input type="text" id="messageInput" placeholder="Type a message..." 
                                           class="w-full border border-gray-300 rounded-lg px-4 py-2 pr-12 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <button class="absolute right-2 top-1/2 transform -translate-y-1/2 p-1 hover:bg-gray-100 rounded" onclick="sendMessage()">
                                        <i class="fas fa-smile text-gray-600"></i>
                                    </button>
                                </div>
                                <button class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-lg transition-colors" onclick="sendMessage()">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Meetings Tab -->
            <div id="meetings" class="tab-content hidden">
                <div class="mb-8">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-3xl font-bold text-gray-800 mb-2">Meeting Scheduler</h2>
                            <p class="text-gray-600">Schedule and manage team meetings</p>
                        </div>
                        <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-medium transition-colors" onclick="openModal('scheduleMeetingModal')">
                            <i class="fas fa-calendar-plus mr-2"></i>Schedule Meeting
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Upcoming Meetings -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Upcoming Meetings</h3>
                            <div class="space-y-4" id="upcomingMeetings">
                                <!-- Meetings will be populated here -->
                            </div>
                        </div>
                    </div>

                    <!-- Calendar Widget -->
                    <div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Calendar</h3>
                            <div id="calendarWidget">
                                <!-- Simple calendar will be here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents Tab -->
            <div id="documents" class="tab-content hidden">
                <div class="mb-8">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-3xl font-bold text-gray-800 mb-2">Document Library</h2>
                            <p class="text-gray-600">Share and manage team documents</p>
                        </div>
                        <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-medium transition-colors" onclick="openModal('uploadDocumentModal')">
                            <i class="fas fa-upload mr-2"></i>Upload Document
                        </button>
                    </div>
                </div>

                <!-- Document Filters -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6">
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex items-center space-x-2">
                            <label class="text-sm font-medium text-gray-700">Category:</label>
                            <select class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                <option>All Categories</option>
                                <option>Research Papers</option>
                                <option>Presentations</option>
                                <option>Reports</option>
                                <option>Templates</option>
                            </select>
                        </div>
                        <div class="flex items-center space-x-2">
                            <label class="text-sm font-medium text-gray-700">Sort by:</label>
                            <select class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                <option>Recent</option>
                                <option>Name</option>
                                <option>Size</option>
                                <option>Type</option>
                            </select>
                        </div>
                        <div class="ml-auto flex items-center space-x-2">
                            <button class="p-2 hover:bg-gray-100 rounded-lg" title="Grid View">
                                <i class="fas fa-th text-gray-600"></i>
                            </button>
                            <button class="p-2 hover:bg-gray-100 rounded-lg" title="List View">
                                <i class="fas fa-list text-gray-600"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Documents Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="documentsGrid">
                    <!-- Documents will be populated here -->
                </div>
            </div>

            <!-- Analytics Tab -->
            <div id="analytics" class="tab-content hidden">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Team Analytics</h2>
                    <p class="text-gray-600">Insights and performance metrics for your team</p>
                </div>

                <!-- Analytics Dashboard -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Productivity Trends</h3>
                        <div style="height: 300px;">
                            <canvas id="productivityChart"></canvas>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Communication Patterns</h3>
                        <div style="height: 300px;">
                            <canvas id="communicationChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Additional Analytics -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Meeting Efficiency</h3>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-green-600 mb-2">87%</div>
                            <p class="text-sm text-gray-600">Average meeting satisfaction</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Response Time</h3>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-blue-600 mb-2">2.3h</div>
                            <p class="text-sm text-gray-600">Average response time</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Collaboration Score</h3>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-purple-600 mb-2">9.2</div>
                            <p class="text-sm text-gray-600">Out of 10</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    
    <!-- Add Task Modal -->
    <div id="addTaskModal" class="modal">
        <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-gray-800">Add New Task</h3>
                <button onclick="closeModal('addTaskModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="addTaskForm" onsubmit="addTask(event)">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Task Title</label>
                        <input type="text" id="taskTitle" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="taskDescription" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Priority</label>
                            <select id="taskPriority" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Assignee</label>
                            <select id="taskAssignee" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Unassigned</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Due Date</label>
                        <input type="date" id="taskDueDate" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal('addTaskModal')" class="px-6 py-2 text-gray-600 hover:text-gray-800">Cancel</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">Create Task</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Schedule Meeting Modal -->
    <div id="scheduleMeetingModal" class="modal">
        <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-gray-800">Schedule Meeting</h3>
                <button onclick="closeModal('scheduleMeetingModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="scheduleMeetingForm" onsubmit="scheduleMeeting(event)">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Meeting Title</label>
                        <input type="text" id="meetingTitle" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                            <input type="date" id="meetingDate" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Time</label>
                            <input type="time" id="meetingTime" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Duration (minutes)</label>
                        <select id="meetingDuration" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="30">30 minutes</option>
                            <option value="60" selected>1 hour</option>
                            <option value="90">1.5 hours</option>
                            <option value="120">2 hours</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Attendees</label>
                        <div class="max-h-32 overflow-y-auto border border-gray-300 rounded-lg p-3">
                            <div id="attendeesList">
                                <!-- Attendees checkboxes will be populated here -->
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="meetingDescription" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal('scheduleMeetingModal')" class="px-6 py-2 text-gray-600 hover:text-gray-800">Cancel</button>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition-colors">Schedule</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Invite User Modal -->
    <div id="inviteUserModal" class="modal">
        <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-gray-800">Invite Team Member</h3>
                <button onclick="closeModal('inviteUserModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="inviteUserForm" onsubmit="inviteUser(event)">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" id="inviteEmail" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" id="inviteName" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <select id="inviteRole" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="member">Team Member</option>
                            <option value="manager">Manager</option>
                            <option value="admin">Administrator</option>
                            <option value="guest">Guest</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Welcome Message</label>
                        <textarea id="inviteMessage" rows="3" placeholder="Welcome to our team! Looking forward to working with you." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal('inviteUserModal')" class="px-6 py-2 text-gray-600 hover:text-gray-800">Cancel</button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition-colors">Send Invite</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Upload Document Modal -->
    <div id="uploadDocumentModal" class="modal">
        <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-gray-800">Upload Document</h3>
                <button onclick="closeModal('uploadDocumentModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="uploadDocumentForm" onsubmit="uploadDocument(event)">
                <div class="space-y-4">
                    <div class="file-upload-zone" id="fileUploadZone">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600 mb-2">Drop files here or click to browse</p>
                        <p class="text-sm text-gray-500">Support for PDF, DOC, PPT, XLS files up to 10MB</p>
                        <input type="file" id="documentFile" class="hidden" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Document Name</label>
                        <input type="text" id="documentName" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select id="documentCategory" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="research">Research Papers</option>
                            <option value="presentation">Presentations</option>
                            <option value="report">Reports</option>
                            <option value="template">Templates</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="documentDescription" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal('uploadDocumentModal')" class="px-6 py-2 text-gray-600 hover:text-gray-800">Cancel</button>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg transition-colors">Upload</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Notification Toast -->
    <div id="notification" class="notification">
        <span id="notificationText"></span>
    </div>

    <script>
        // Global data storage (simulating database)
        let teamData = {
            members: [
                { id: 1, name: 'Dr. Ahmed Al-Sa\'di', email: 'ahmed@university.edu', role: 'admin', status: 'online', avatar: 'DA', color: '#667eea' },
                { id: 2, name: 'Sarah Mitchell', email: 'sarah@university.edu', role: 'manager', status: 'online', avatar: 'SM', color: '#10b981' },
                { id: 3, name: 'Michael Chen', email: 'michael@university.edu', role: 'member', status: 'offline', avatar: 'MC', color: '#f59e0b' },
                { id: 4, name: 'Emily Rodriguez', email: 'emily@university.edu', role: 'member', status: 'online', avatar: 'ER', color: '#ef4444' },
                { id: 5, name: 'David Kim', email: 'david@university.edu', role: 'member', status: 'away', avatar: 'DK', color: '#8b5cf6' },
                { id: 6, name: 'Lisa Thompson', email: 'lisa@university.edu', role: 'guest', status: 'online', avatar: 'LT', color: '#06b6d4' }
            ],
            tasks: [
                { id: 1, title: 'Research Literature Review', description: 'Complete comprehensive literature review for AI project', priority: 'high', status: 'progress', assignee: 2, dueDate: '2024-12-20' },
                { id: 2, title: 'Project Proposal Draft', description: 'Draft initial project proposal', priority: 'medium', status: 'todo', assignee: 3, dueDate: '2024-12-18' },
                { id: 3, title: 'Data Collection Setup', description: 'Set up data collection infrastructure', priority: 'high', status: 'review', assignee: 4, dueDate: '2024-12-22' },
                { id: 4, title: 'Team Meeting Preparation', description: 'Prepare agenda for weekly team meeting', priority: 'low', status: 'done', assignee: 1, dueDate: '2024-12-15' }
            ],
            meetings: [
                { id: 1, title: 'Weekly Team Standup', date: '2024-12-16', time: '10:00', duration: 60, attendees: [1, 2, 3, 4], description: 'Weekly progress update and planning' },
                { id: 2, title: 'Research Review Session', date: '2024-12-18', time: '14:00', duration: 120, attendees: [1, 2, 5], description: 'Review research findings and next steps' },
                { id: 3, title: 'Client Presentation', date: '2024-12-20', time: '15:00', duration: 90, attendees: [1, 2, 3, 4, 5, 6], description: 'Present project progress to stakeholders' }
            ],
            messages: [
                { id: 1, from: 2, to: 1, content: 'The literature review is almost complete!', timestamp: new Date('2024-12-15T14:30:00') },
                { id: 2, from: 1, to: 2, content: 'Great work! Can you share the draft by tomorrow?', timestamp: new Date('2024-12-15T14:32:00') },
                { id: 3, from: 3, to: 1, content: 'Need help with the data setup', timestamp: new Date('2024-12-15T15:15:00') }
            ],
            documents: [
                { id: 1, name: 'Project Charter v2.0', category: 'report', size: '2.4 MB', uploadedBy: 1, uploadDate: '2024-12-10', type: 'pdf' },
                { id: 2, name: 'Research Methodology', category: 'research', size: '1.8 MB', uploadedBy: 2, uploadDate: '2024-12-12', type: 'docx' },
                { id: 3, name: 'Team Presentation Template', category: 'template', size: '3.2 MB', uploadedBy: 1, uploadDate: '2024-12-08', type: 'pptx' }
            ]
        };

        // Initialize application
        document.addEventListener('DOMContentLoaded', function() {
            initializeApp();
        });

        function initializeApp() {
            setupEventListeners();
            populateDropdowns();
            renderDashboard();
            renderTasks();
            renderTeamMembers();
            renderMessages();
            renderMeetings();
            renderDocuments();
            initializeCharts();
            
            // Load saved data from localStorage
            loadDataFromStorage();
        }

        function setupEventListeners() {
            // Tab switching
            document.querySelectorAll('.tab-button').forEach(button => {
                button.addEventListener('click', function() {
                    const tabId = this.dataset.tab;
                    switchTab(tabId);
                });
            });

            // User menu toggle
            document.getElementById('userMenuBtn').addEventListener('click', function() {
                document.getElementById('userMenu').classList.toggle('hidden');
            });

            // Message input enter key
            document.getElementById('messageInput').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            });

            // File upload zone
            const uploadZone = document.getElementById('fileUploadZone');
            if (uploadZone) {
                uploadZone.addEventListener('click', () => document.getElementById('documentFile').click());
                uploadZone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    uploadZone.classList.add('dragover');
                });
                uploadZone.addEventListener('dragleave', () => {
                    uploadZone.classList.remove('dragover');
                });
                uploadZone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    uploadZone.classList.remove('dragover');
                    // Handle file drop
                });
            }
        }

        function switchTab(tabId) {
            // Update tab buttons
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
                btn.classList.add('text-gray-600', 'hover:bg-gray-200');
            });
            
            document.querySelector(`[data-tab="${tabId}"]`).classList.add('active');

            // Update tab content
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            document.getElementById(tabId).classList.remove('hidden');

            // Load tab-specific data
            if (tabId === 'analytics') {
                setTimeout(() => {
                    initializeAnalyticsCharts();
                }, 100);
            }
        }

        function populateDropdowns() {
            // Populate assignee dropdowns
            const assigneeSelects = document.querySelectorAll('#taskAssignee, #assigneeFilter');
            assigneeSelects.forEach(select => {
                select.innerHTML = '<option value="">Unassigned</option>';
                teamData.members.forEach(member => {
                    select.innerHTML += `<option value="${member.id}">${member.name}</option>`;
                });
            });

            // Populate attendees list for meetings
            const attendeesList = document.getElementById('attendeesList');
            if (attendeesList) {
                attendeesList.innerHTML = teamData.members.map(member => `
                    <label class="flex items-center space-x-2 mb-2">
                        <input type="checkbox" value="${member.id}" class="rounded">
                        <span class="text-sm">${member.name}</span>
                    </label>
                `).join('');
            }
        }

        function renderDashboard() {
            // Update dashboard statistics
            document.getElementById('activeProjects').textContent = '12';
            document.getElementById('teamMembers').textContent = teamData.members.length;
            document.getElementById('completedTasks').textContent = teamData.tasks.filter(t => t.status === 'done').length;

            // Render recent activity
            const activityContainer = document.getElementById('recentActivity');
            const recentActivities = [
                { type: 'task', user: 'Sarah Mitchell', action: 'completed task', target: 'Literature Review', time: '2 hours ago', icon: 'fa-check-circle', color: 'text-green-600' },
                { type: 'meeting', user: 'Dr. Ahmed', action: 'scheduled meeting', target: 'Research Review', time: '4 hours ago', icon: 'fa-calendar', color: 'text-blue-600' },
                { type: 'document', user: 'Michael Chen', action: 'uploaded document', target: 'Project Charter', time: '6 hours ago', icon: 'fa-file-upload', color: 'text-purple-600' },
                { type: 'message', user: 'Emily Rodriguez', action: 'sent message', target: 'in General chat', time: '8 hours ago', icon: 'fa-comment', color: 'text-yellow-600' }
            ];

            activityContainer.innerHTML = recentActivities.map(activity => `
                <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg">
                    <div class="flex-shrink-0">
                        <i class="fas ${activity.icon} ${activity.color} text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-800">
                            <span class="font-medium">${activity.user}</span> ${activity.action} 
                            <span class="font-medium">${activity.target}</span>
                        </p>
                        <p class="text-xs text-gray-500">${activity.time}</p>
                    </div>
                </div>
            `).join('');
        }

        function renderTasks() {
            const taskColumns = {
                'todo': document.getElementById('todoTasks'),
                'progress': document.getElementById('progressTasks'),
                'review': document.getElementById('reviewTasks'),
                'done': document.getElementById('doneTasks')
            };

            // Clear existing tasks
            Object.values(taskColumns).forEach(column => {
                if (column) column.innerHTML = '';
            });

            // Render tasks in appropriate columns
            teamData.tasks.forEach(task => {
                const assignee = teamData.members.find(m => m.id === task.assignee);
                const taskElement = createTaskElement(task, assignee);
                
                const column = taskColumns[task.status];
                if (column) {
                    column.appendChild(taskElement);
                }
            });

            // Update task counts
            updateTaskCounts();
        }

        function createTaskElement(task, assignee) {
            const element = document.createElement('div');
            element.className = `bg-white p-4 rounded-lg border shadow-sm card-hover priority-${task.priority}`;
            element.innerHTML = `
                <div class="flex justify-between items-start mb-2">
                    <h4 class="font-medium text-gray-800 text-sm">${task.title}</h4>
                    <div class="flex space-x-1">
                        <button onclick="editTask(${task.id})" class="text-gray-400 hover:text-blue-600">
                            <i class="fas fa-edit text-xs"></i>
                        </button>
                        <button onclick="deleteTask(${task.id})" class="text-gray-400 hover:text-red-600">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </div>
                </div>
                <p class="text-xs text-gray-600 mb-3">${task.description}</p>
                <div class="flex justify-between items-center mb-2">
                    <span class="px-2 py-1 text-xs rounded-full ${getPriorityClass(task.priority)}">${task.priority}</span>
                    ${assignee ? `<div class="avatar avatar-sm" style="background: ${assignee.color}" title="${assignee.name}">${assignee.avatar}</div>` : '<div class="w-6"></div>'}
                </div>
                ${task.dueDate ? `<p class="text-xs text-gray-500"><i class="fas fa-calendar mr-1"></i>Due: ${formatDate(task.dueDate)}</p>` : ''}
            `;
            return element;
        }

        function getPriorityClass(priority) {
            const classes = {
                'high': 'bg-red-100 text-red-800',
                'medium': 'bg-yellow-100 text-yellow-800',
                'low': 'bg-green-100 text-green-800'
            };
            return classes[priority] || 'bg-gray-100 text-gray-800';
        }

        function updateTaskCounts() {
            const counts = {
                'todo': teamData.tasks.filter(t => t.status === 'todo').length,
                'progress': teamData.tasks.filter(t => t.status === 'progress').length,
                'review': teamData.tasks.filter(t => t.status === 'review').length,
                'done': teamData.tasks.filter(t => t.status === 'done').length
            };

            Object.entries(counts).forEach(([status, count]) => {
                const element = document.getElementById(`${status}Count`);
                if (element) element.textContent = count;
            });

            // Update sidebar task count
            const totalActiveTasks = counts.todo + counts.progress + counts.review;
            document.getElementById('taskCount').textContent = totalActiveTasks;
        }

        function renderTeamMembers() {
            const container = document.getElementById('teamMembersList');
            if (!container) return;

            container.innerHTML = teamData.members.map(member => `
                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50">
                    <div class="flex items-center space-x-4">
                        <div class="avatar" style="background: ${member.color}">${member.avatar}</div>
                        <div>
                            <h4 class="font-medium text-gray-800">${member.name}</h4>
                            <p class="text-sm text-gray-500">${member.email}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="role-badge role-${member.role}">${member.role}</span>
                        <div class="flex items-center space-x-2">
                            ${member.status === 'online' ? '<div class="online-indicator"></div>' : ''}
                            <span class="text-sm text-gray-500">${member.status}</span>
                        </div>
                        <div class="flex space-x-2">
                            <button onclick="editMember(${member.id})" class="text-gray-400 hover:text-blue-600">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="removeMember(${member.id})" class="text-gray-400 hover:text-red-600">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');

            // Update online count
            const onlineCount = teamData.members.filter(m => m.status === 'online').length;
            document.getElementById('onlineCount').textContent = onlineCount;
        }

        function renderMessages() {
            // Render chat list
            const chatList = document.getElementById('chatList');
            if (chatList) {
                const conversations = teamData.members.filter(m => m.id !== 1); // Exclude current user
                chatList.innerHTML = conversations.map(member => `
                    <div class="flex items-center space-x-3 p-3 hover:bg-gray-100 rounded-lg cursor-pointer" onclick="openChat(${member.id})">
                        <div class="avatar avatar-sm" style="background: ${member.color}">${member.avatar}</div>
                        <div class="flex-1">
                            <h5 class="font-medium text-gray-800 text-sm">${member.name}</h5>
                            <p class="text-xs text-gray-500">Click to start conversation</p>
                        </div>
                        ${member.status === 'online' ? '<div class="online-indicator"></div>' : ''}
                    </div>
                `).join('');
            }

            // Render sample messages
            const chatMessages = document.getElementById('chatMessages');
            if (chatMessages) {
                const sampleMessages = [
                    { from: 'other', content: 'Hi Dr. Ahmed! I wanted to update you on the literature review progress.', time: '14:30' },
                    { from: 'me', content: 'Great! How is it coming along?', time: '14:32' },
                    { from: 'other', content: 'I\'ve covered about 80% of the papers. Should have the complete draft by tomorrow.', time: '14:35' },
                    { from: 'me', content: 'Excellent work! Take your time to ensure quality. Let me know if you need any guidance.', time: '14:37' }
                ];

                chatMessages.innerHTML = sampleMessages.map(msg => `
                    <div class="message-bubble ${msg.from === 'me' ? 'message-sent' : 'message-received'} p-3 mb-3">
                        <p class="text-sm">${msg.content}</p>
                        <p class="text-xs opacity-70 mt-1">${msg.time}</p>
                    </div>
                `).join('');

                // Scroll to bottom
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            // Update message count
            document.getElementById('messageCount').textContent = teamData.messages.length;
        }

        function renderMeetings() {
            const container = document.getElementById('upcomingMeetings');
            if (!container) return;

            container.innerHTML = teamData.meetings.map(meeting => `
                <div class="meeting-card bg-white p-4 rounded-lg border shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-3">
                        <h4 class="font-medium text-gray-800">${meeting.title}</h4>
                        <div class="flex space-x-2">
                            <button onclick="editMeeting(${meeting.id})" class="text-gray-400 hover:text-blue-600">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                            <button onclick="deleteMeeting(${meeting.id})" class="text-gray-400 hover:text-red-600">
                                <i class="fas fa-trash text-sm"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4 text-sm text-gray-600 mb-2">
                        <span><i class="fas fa-calendar mr-1"></i>${formatDate(meeting.date)}</span>
                        <span><i class="fas fa-clock mr-1"></i>${meeting.time}</span>
                        <span><i class="fas fa-users mr-1"></i>${meeting.attendees.length} attendees</span>
                    </div>
                    <p class="text-sm text-gray-600 mb-3">${meeting.description}</p>
                    <div class="flex justify-between items-center">
                        <div class="flex -space-x-2">
                            ${meeting.attendees.slice(0, 4).map(attendeeId => {
                                const attendee = teamData.members.find(m => m.id === attendeeId);
                                return `<div class="avatar avatar-sm border-2 border-white" style="background: ${attendee?.color}" title="${attendee?.name}">${attendee?.avatar}</div>`;
                            }).join('')}
                            ${meeting.attendees.length > 4 ? `<div class="avatar avatar-sm border-2 border-white bg-gray-500">+${meeting.attendees.length - 4}</div>` : ''}
                        </div>
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm transition-colors">
                            Join Meeting
                        </button>
                    </div>
                </div>
            `).join('');

            // Update meeting count
            document.getElementById('meetingCount').textContent = teamData.meetings.length;
        }

        function renderDocuments() {
            const container = document.getElementById('documentsGrid');
            if (!container) return;

            const getFileIcon = (type) => {
                const icons = {
                    'pdf': 'fa-file-pdf text-red-500',
                    'docx': 'fa-file-word text-blue-500',
                    'pptx': 'fa-file-powerpoint text-orange-500',
                    'xlsx': 'fa-file-excel text-green-500'
                };
                return icons[type] || 'fa-file text-gray-500';
            };

            container.innerHTML = teamData.documents.map(doc => {
                const uploader = teamData.members.find(m => m.id === doc.uploadedBy);
                return `
                    <div class="bg-white p-6 rounded-lg border shadow-sm card-hover">
                        <div class="flex items-center space-x-4 mb-4">
                            <i class="fas ${getFileIcon(doc.type)} text-3xl"></i>
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-800">${doc.name}</h4>
                                <p class="text-sm text-gray-500">${doc.size}</p>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="downloadDocument(${doc.id})" class="text-gray-400 hover:text-blue-600">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button onclick="deleteDocument(${doc.id})" class="text-gray-400 hover:text-red-600">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 text-sm text-gray-600">
                            <div class="avatar avatar-sm" style="background: ${uploader?.color}">${uploader?.avatar}</div>
                            <span>Uploaded by ${uploader?.name}</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">${formatDate(doc.uploadDate)}</p>
                        <div class="mt-3">
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">${doc.category}</span>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function initializeCharts() {
            // Performance Chart
            const performanceCtx = document.getElementById('performanceChart');
            if (performanceCtx) {
                new Chart(performanceCtx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Team Performance',
                            data: [65, 70, 75, 80, 85, 88],
                            borderColor: '#667eea',
                            backgroundColor: 'rgba(102, 126, 234, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });
            }

            // Task Distribution Chart
            const taskDistCtx = document.getElementById('taskDistributionChart');
            if (taskDistCtx) {
                new Chart(taskDistCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['To Do', 'In Progress', 'In Review', 'Done'],
                        datasets: [{
                            data: [
                                teamData.tasks.filter(t => t.status === 'todo').length,
                                teamData.tasks.filter(t => t.status === 'progress').length,
                                teamData.tasks.filter(t => t.status === 'review').length,
                                teamData.tasks.filter(t => t.status === 'done').length
                            ],
                            backgroundColor: ['#9ca3af', '#3b82f6', '#f59e0b', '#10b981']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            }

            // Role Distribution Chart
            const roleDistCtx = document.getElementById('roleDistributionChart');
            if (roleDistCtx) {
                const roleCounts = teamData.members.reduce((acc, member) => {
                    acc[member.role] = (acc[member.role] || 0) + 1;
                    return acc;
                }, {});

                new Chart(roleDistCtx, {
                    type: 'pie',
                    data: {
                        labels: Object.keys(roleCounts),
                        datasets: [{
                            data: Object.values(roleCounts),
                            backgroundColor: ['#667eea', '#10b981', '#f59e0b', '#ef4444']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            }
        }

        function initializeAnalyticsCharts() {
            // Productivity Chart
            const productivityCtx = document.getElementById('productivityChart');
            if (productivityCtx) {
                new Chart(productivityCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                        datasets: [{
                            label: 'Tasks Completed',
                            data: [12, 19, 8, 15, 22, 8, 5],
                            backgroundColor: 'rgba(102, 126, 234, 0.7)'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            }

            // Communication Chart
            const communicationCtx = document.getElementById('communicationChart');
            if (communicationCtx) {
                new Chart(communicationCtx, {
                    type: 'line',
                    data: {
                        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                        datasets: [{
                            label: 'Messages Sent',
                            data: [45, 52, 38, 67],
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            }
        }

        // Modal functions
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        // CRUD Operations
        function addTask(event) {
            event.preventDefault();
            
            const title = document.getElementById('taskTitle').value;
            const description = document.getElementById('taskDescription').value;
            const priority = document.getElementById('taskPriority').value;
            const assignee = parseInt(document.getElementById('taskAssignee').value) || null;
            const dueDate = document.getElementById('taskDueDate').value;
            
            const newTask = {
                id: Date.now(),
                title,
                description,
                priority,
                assignee,
                dueDate,
                status: 'todo'
            };
            
            teamData.tasks.push(newTask);
            renderTasks();
            saveDataToStorage();
            closeModal('addTaskModal');
            showNotification('Task created successfully!', 'success');
            
            // Reset form
            document.getElementById('addTaskForm').reset();
        }

        function deleteTask(taskId) {
            if (confirm('Are you sure you want to delete this task?')) {
                teamData.tasks = teamData.tasks.filter(task => task.id !== taskId);
                renderTasks();
                saveDataToStorage();
                showNotification('Task deleted successfully!', 'success');
            }
        }

        function scheduleMeeting(event) {
            event.preventDefault();
            
            const title = document.getElementById('meetingTitle').value;
            const date = document.getElementById('meetingDate').value;
            const time = document.getElementById('meetingTime').value;
            const duration = parseInt(document.getElementById('meetingDuration').value);
            const description = document.getElementById('meetingDescription').value;
            
            // Get selected attendees
            const attendeeCheckboxes = document.querySelectorAll('#attendeesList input[type="checkbox"]:checked');
            const attendees = Array.from(attendeeCheckboxes).map(cb => parseInt(cb.value));
            
            const newMeeting = {
                id: Date.now(),
                title,
                date,
                time,
                duration,
                attendees,
                description
            };
            
            teamData.meetings.push(newMeeting);
            renderMeetings();
            saveDataToStorage();
            closeModal('scheduleMeetingModal');
            showNotification('Meeting scheduled successfully!', 'success');
            
            // Reset form
            document.getElementById('scheduleMeetingForm').reset();
        }

        function inviteUser(event) {
            event.preventDefault();
            
            const email = document.getElementById('inviteEmail').value;
            const name = document.getElementById('inviteName').value;
            const role = document.getElementById('inviteRole').value;
            const message = document.getElementById('inviteMessage').value;
            
            const newMember = {
                id: Date.now(),
                name,
                email,
                role,
                status: 'offline',
                avatar: name.split(' ').map(n => n[0]).join('').toUpperCase(),
                color: getRandomColor()
            };
            
            teamData.members.push(newMember);
            renderTeamMembers();
            populateDropdowns();
            saveDataToStorage();
            closeModal('inviteUserModal');
            showNotification(`Invitation sent to ${name}!`, 'success');
            
            // Reset form
            document.getElementById('inviteUserForm').reset();
        }

        function uploadDocument(event) {
            event.preventDefault();
            
            const name = document.getElementById('documentName').value;
            const category = document.getElementById('documentCategory').value;
            const description = document.getElementById('documentDescription').value;
            
            const newDocument = {
                id: Date.now(),
                name,
                category,
                description,
                size: '2.1 MB', // Simulated
                uploadedBy: 1, // Current user
                uploadDate: new Date().toISOString().split('T')[0],
                type: 'pdf' // Simulated
            };
            
            teamData.documents.push(newDocument);
            renderDocuments();
            saveDataToStorage();
            closeModal('uploadDocumentModal');
            showNotification('Document uploaded successfully!', 'success');
            
            // Reset form
            document.getElementById('uploadDocumentForm').reset();
        }

        // Helper functions
        function sendMessage() {
            const input = document.getElementById('messageInput');
            const message = input.value.trim();
            
            if (message) {
                // Add message to chat
                const chatMessages = document.getElementById('chatMessages');
                const messageElement = document.createElement('div');
                messageElement.className = 'message-bubble message-sent p-3 mb-3';
                messageElement.innerHTML = `
                    <p class="text-sm">${message}</p>
                    <p class="text-xs opacity-70 mt-1">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</p>
                `;
                chatMessages.appendChild(messageElement);
                chatMessages.scrollTop = chatMessages.scrollHeight;
                
                input.value = '';
                
                // Simulate response after delay
                setTimeout(() => {
                    const responseElement = document.createElement('div');
                    responseElement.className = 'message-bubble message-received p-3 mb-3';
                    responseElement.innerHTML = `
                        <p class="text-sm">Thanks for the update! I'll review it shortly.</p>
                        <p class="text-xs opacity-70 mt-1">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</p>
                    `;
                    chatMessages.appendChild(responseElement);
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }, 1000);
            }
        }

        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const notificationText = document.getElementById('notificationText');
            
            notificationText.textContent = message;
            notification.className = `notification ${type} show`;
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric' 
            });
        }

        function getRandomColor() {
            const colors = ['#667eea', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4'];
            return colors[Math.floor(Math.random() * colors.length)];
        }

        function saveDataToStorage() {
            localStorage.setItem('teamCollaborationData', JSON.stringify(teamData));
        }

        function loadDataFromStorage() {
            const saved = localStorage.getItem('teamCollaborationData');
            if (saved) {
                teamData = JSON.parse(saved);
            }
        }

        // Placeholder functions for edit operations
        function editTask(taskId) {
            showNotification('Task editing feature coming soon!', 'warning');
        }

        function editMeeting(meetingId) {
            showNotification('Meeting editing feature coming soon!', 'warning');
        }

        function editMember(memberId) {
            showNotification('Member editing feature coming soon!', 'warning');
        }

        function removeMember(memberId) {
            if (confirm('Are you sure you want to remove this member?')) {
                teamData.members = teamData.members.filter(member => member.id !== memberId);
                renderTeamMembers();
                populateDropdowns();
                saveDataToStorage();
                showNotification('Member removed successfully!', 'success');
            }
        }

        function deleteMeeting(meetingId) {
            if (confirm('Are you sure you want to cancel this meeting?')) {
                teamData.meetings = teamData.meetings.filter(meeting => meeting.id !== meetingId);
                renderMeetings();
                saveDataToStorage();
                showNotification('Meeting cancelled successfully!', 'success');
            }
        }

        function deleteDocument(docId) {
            if (confirm('Are you sure you want to delete this document?')) {
                teamData.documents = teamData.documents.filter(doc => doc.id !== docId);
                renderDocuments();
                saveDataToStorage();
                showNotification('Document deleted successfully!', 'success');
            }
        }

        function downloadDocument(docId) {
            showNotification('Document download feature coming soon!', 'warning');
        }

        function openChat(memberId) {
            showNotification(`Opening chat with ${teamData.members.find(m => m.id === memberId)?.name}`, 'success');
        }

        function startNewConversation() {
            showNotification('New conversation feature coming soon!', 'warning');
        }

        function clearFilters() {
            document.getElementById('statusFilter').value = 'all';
            document.getElementById('priorityFilter').value = 'all';
            document.getElementById('assigneeFilter').value = 'all';
            showNotification('Filters cleared!', 'success');
        }

        /*
        PHP Backend Structure (for actual implementation):
        
        // config/database.php
        <?php
        class Database {
            private $host = 'localhost';
            private $dbname = 'team_collaboration';
            private $username = 'your_username';
            private $password = 'your_password';
            
            public function connect() {
                try {
                    $pdo = new PDO("mysql:host=$this->host;dbname=$this->dbname", 
                                   $this->username, $this->password);
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    return $pdo;
                } catch(PDOException $e) {
                    die("Connection failed: " . $e->getMessage());
                }
            }
        }
        ?>
        
        // api/tasks.php
        <?php
        header('Content-Type: application/json');
        include_once '../config/database.php';
        
        class TaskAPI {
            private $db;
            
            public function __construct() {
                $database = new Database();
                $this->db = $database->connect();
            }
            
            public function createTask($data) {
                $sql = "INSERT INTO tasks (title, description, priority, assignee_id, due_date, status) 
                        VALUES (:title, :description, :priority, :assignee, :due_date, :status)";
                $stmt = $this->db->prepare($sql);
                return $stmt->execute([
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'priority' => $data['priority'],
                    'assignee' => $data['assignee'],
                    'due_date' => $data['dueDate'],
                    'status' => 'todo'
                ]);
            }
            
            public function getTasks() {
                $sql = "SELECT t.*, u.name as assignee_name 
                        FROM tasks t 
                        LEFT JOIN users u ON t.assignee_id = u.id 
                        ORDER BY t.created_at DESC";
                $stmt = $this->db->query($sql);
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            
            public function updateTask($id, $data) {
                $sql = "UPDATE tasks SET title = :title, description = :description, 
                        priority = :priority, assignee_id = :assignee, due_date = :due_date, 
                        status = :status WHERE id = :id";
                $stmt = $this->db->prepare($sql);
                return $stmt->execute(array_merge($data, ['id' => $id]));
            }
            
            public function deleteTask($id) {
                $sql = "DELETE FROM tasks WHERE id = :id";
                $stmt = $this->db->prepare($sql);
                return $stmt->execute(['id' => $id]);
            }
        }
        
        $method = $_SERVER['REQUEST_METHOD'];
        $api = new TaskAPI();
        
        switch($method) {
            case 'GET':
                echo json_encode($api->getTasks());
                break;
            case 'POST':
                $data = json_decode(file_get_contents('php://input'), true);
                $result = $api->createTask($data);
                echo json_encode(['success' => $result]);
                break;
            case 'PUT':
                $data = json_decode(file_get_contents('php://input'), true);
                $id = $_GET['id'];
                $result = $api->updateTask($id, $data);
                echo json_encode(['success' => $result]);
                break;
            case 'DELETE':
                $id = $_GET['id'];
                $result = $api->deleteTask($id);
                echo json_encode(['success' => $result]);
                break;
        }
        ?>
        
        Database Schema:
        
        CREATE DATABASE team_collaboration;
        USE team_collaboration;
        
        CREATE TABLE users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            role ENUM('admin', 'manager', 'member', 'guest') DEFAULT 'member',
            status ENUM('online', 'offline', 'away') DEFAULT 'offline',
            avatar VARCHAR(10),
            color VARCHAR(7),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        
        CREATE TABLE tasks (
            id INT PRIMARY KEY AUTO_INCREMENT,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
            status ENUM('todo', 'progress', 'review', 'done') DEFAULT 'todo',
            assignee_id INT,
            due_date DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (assignee_id) REFERENCES users(id) ON DELETE SET NULL
        );
        
        CREATE TABLE meetings (
            id INT PRIMARY KEY AUTO_INCREMENT,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            meeting_date DATE NOT NULL,
            meeting_time TIME NOT NULL,
            duration INT DEFAULT 60,
            organizer_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (organizer_id) REFERENCES users(id) ON DELETE CASCADE
        );
        
        CREATE TABLE meeting_attendees (
            meeting_id INT,
            user_id INT,
            status ENUM('invited', 'accepted', 'declined') DEFAULT 'invited',
            PRIMARY KEY (meeting_id, user_id),
            FOREIGN KEY (meeting_id) REFERENCES meetings(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        );
        
        CREATE TABLE messages (
            id INT PRIMARY KEY AUTO_INCREMENT,
            from_user_id INT,
            to_user_id INT,
            content TEXT NOT NULL,
            sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            read_at TIMESTAMP NULL,
            FOREIGN KEY (from_user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (to_user_id) REFERENCES users(id) ON DELETE CASCADE
        );
        
        CREATE TABLE documents (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            category ENUM('research', 'presentation', 'report', 'template', 'other') DEFAULT 'other',
            file_type VARCHAR(10),
            file_size VARCHAR(20),
            file_path VARCHAR(500),
            description TEXT,
            uploaded_by INT,
            uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
        );
        */
    </script>
</body>
</html>
