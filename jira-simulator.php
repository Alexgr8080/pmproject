<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Jira Project Management Simulator - Dr. Ahmed Al-Sa'di</title>
    
    <!-- CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .jira-sidebar {
            background: linear-gradient(180deg, #0747A6 0%, #0A3B8A 100%);
            width: 260px;
            transition: all 0.3s ease;
        }
        
        .jira-sidebar.collapsed {
            width: 60px;
        }
        
        .nav-item {
            transition: all 0.3s ease;
            border-radius: 8px;
            margin: 4px 8px;
        }
        
        .nav-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .nav-item.active {
            background-color: rgba(255, 255, 255, 0.2);
            border-left: 3px solid #FFF;
        }
        
        .jira-card {
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .jira-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .issue-card {
            border-left: 4px solid #2563eb;
            background: white;
            margin-bottom: 8px;
            border-radius: 4px;
            padding: 12px;
            cursor: grab;
        }
        
        .issue-card:active {
            cursor: grabbing;
        }
        
        .issue-card.bug { border-left-color: #dc2626; }
        .issue-card.story { border-left-color: #10b981; }
        .issue-card.task { border-left-color: #f59e0b; }
        .issue-card.epic { border-left-color: #8b5cf6; }
        
        .priority-critical { color: #dc2626; }
        .priority-high { color: #ea580c; }
        .priority-medium { color: #f59e0b; }
        .priority-low { color: #10b981; }
        
        .status-todo { background-color: #f3f4f6; }
        .status-progress { background-color: #dbeafe; }
        .status-review { background-color: #fef3c7; }
        .status-done { background-color: #dcfce7; }
        
        .kanban-column {
            min-height: 500px;
            background-color: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 16px;
            margin: 8px;
            min-width: 300px;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 50;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s ease;
        }
        
        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: white;
            border-radius: 12px;
            max-width: 800px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .sprint-card {
            border: 2px dashed #cbd5e0;
            border-radius: 8px;
            padding: 16px;
            margin: 8px 0;
            transition: all 0.3s ease;
        }
        
        .sprint-card.active {
            border-color: #10b981;
            background-color: #f0fdf4;
        }
        
        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            color: white;
        }
        
        .avatar-blue { background-color: #3b82f6; }
        .avatar-green { background-color: #10b981; }
        .avatar-yellow { background-color: #f59e0b; }
        .avatar-red { background-color: #ef4444; }
        .avatar-purple { background-color: #8b5cf6; }
        .avatar-pink { background-color: #ec4899; }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 60;
            padding: 16px 24px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease;
        }
        
        .notification.show {
            opacity: 1;
            transform: translateX(0);
        }
        
        .notification.success { background-color: #10b981; }
        .notification.error { background-color: #ef4444; }
        .notification.warning { background-color: #f59e0b; }
        .notification.info { background-color: #3b82f6; }
        
        .loading-spinner {
            border: 2px solid #f3f4f6;
            border-top: 2px solid #3b82f6;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        .tab-btn {
            transition: all 0.3s ease;
        }
        
        .tab-btn.active {
            background-color: #3b82f6;
            color: white;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Notification Container -->
    <div id="notification" class="notification"></div>
    
    <!-- Main Container -->
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="jira-sidebar text-white flex-shrink-0" id="sidebar">
            <div class="p-4">
                <div class="flex items-center mb-8">
                    <img src="https://nzqri.co.nz/wp-content/uploads/2023/05/ahmed-300x300.webp" alt="Dr. Ahmed" class="w-10 h-10 rounded-full mr-3">
                    <div class="sidebar-text">
                        <h2 class="font-bold text-lg">Academic Jira</h2>
                        <p class="text-xs opacity-75">Dr. Ahmed Al-Sa'di</p>
                    </div>
                </div>
                
                <nav class="space-y-1">
                    <a href="#" class="nav-item active flex items-center p-3 text-sm" data-section="dashboard">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span class="ml-3 sidebar-text">Dashboard</span>
                    </a>
                    <a href="#" class="nav-item flex items-center p-3 text-sm" data-section="projects">
                        <i class="fas fa-folder w-5"></i>
                        <span class="ml-3 sidebar-text">Projects</span>
                    </a>
                    <a href="#" class="nav-item flex items-center p-3 text-sm" data-section="issues">
                        <i class="fas fa-ticket-alt w-5"></i>
                        <span class="ml-3 sidebar-text">Issues</span>
                    </a>
                    <a href="#" class="nav-item flex items-center p-3 text-sm" data-section="kanban">
                        <i class="fas fa-columns w-5"></i>
                        <span class="ml-3 sidebar-text">Board</span>
                    </a>
                    <a href="#" class="nav-item flex items-center p-3 text-sm" data-section="backlog">
                        <i class="fas fa-list w-5"></i>
                        <span class="ml-3 sidebar-text">Backlog</span>
                    </a>
                    <a href="#" class="nav-item flex items-center p-3 text-sm" data-section="sprints">
                        <i class="fas fa-running w-5"></i>
                        <span class="ml-3 sidebar-text">Sprints</span>
                    </a>
                    <a href="#" class="nav-item flex items-center p-3 text-sm" data-section="team">
                        <i class="fas fa-users w-5"></i>
                        <span class="ml-3 sidebar-text">Team</span>
                    </a>
                    <a href="#" class="nav-item flex items-center p-3 text-sm" data-section="reports">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span class="ml-3 sidebar-text">Reports</span>
                    </a>
                </nav>
                
                <div class="mt-8 pt-4 border-t border-white border-opacity-20">
                    <button onclick="toggleSidebar()" class="w-full text-left p-3 text-sm hover:bg-white hover:bg-opacity-10 rounded">
                        <i class="fas fa-chevron-left w-5"></i>
                        <span class="ml-3 sidebar-text">Collapse</span>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800" id="pageTitle">Dashboard</h1>
                        <p class="text-gray-600">Academic Project Management System</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg" onclick="showCreateIssueModal()">
                            <i class="fas fa-plus mr-2"></i>Create Issue
                        </button>
                        <div class="relative">
                            <button class="flex items-center space-x-2 text-gray-600 hover:text-gray-800">
                                <div class="avatar avatar-blue">DA</div>
                                <span>Dr. Ahmed</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Content Area -->
            <div class="flex-1 overflow-y-auto p-6">
                
                <!-- Dashboard Section -->
                <div id="dashboard" class="section">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <div class="jira-card bg-white p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-3xl font-bold text-blue-600" id="totalIssues">24</h3>
                                    <p class="text-gray-600">Total Issues</p>
                                </div>
                                <i class="fas fa-ticket-alt text-3xl text-blue-500"></i>
                            </div>
                        </div>
                        
                        <div class="jira-card bg-white p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-3xl font-bold text-green-600" id="completedIssues">18</h3>
                                    <p class="text-gray-600">Completed</p>
                                </div>
                                <i class="fas fa-check-circle text-3xl text-green-500"></i>
                            </div>
                        </div>
                        
                        <div class="jira-card bg-white p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-3xl font-bold text-yellow-600" id="activeIssues">4</h3>
                                    <p class="text-gray-600">In Progress</p>
                                </div>
                                <i class="fas fa-spinner text-3xl text-yellow-500"></i>
                            </div>
                        </div>
                        
                        <div class="jira-card bg-white p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-3xl font-bold text-red-600" id="blockedIssues">2</h3>
                                    <p class="text-gray-600">Blocked</p>
                                </div>
                                <i class="fas fa-exclamation-triangle text-3xl text-red-500"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold mb-4">Sprint Progress</h3>
                            <div style="height: 300px;">
                                <canvas id="sprintChart"></canvas>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold mb-4">Issue Types Distribution</h3>
                            <div style="height: 300px;">
                                <canvas id="issueTypeChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-6 border-b">
                            <h3 class="text-lg font-semibold">Recent Activity</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4" id="recentActivity">
                                <!-- Activity items will be populated here -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Projects Section -->
                <div id="projects" class="section" style="display: none;">
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-xl font-semibold">Projects</h2>
                            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg" onclick="showCreateProjectModal()">
                                <i class="fas fa-plus mr-2"></i>Create Project
                            </button>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="projectsList">
                            <!-- Projects will be populated here -->
                        </div>
                    </div>
                </div>
                
                <!-- Issues Section -->
                <div id="issues" class="section" style="display: none;">
                    <div class="mb-6">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                            <h2 class="text-xl font-semibold">Issues</h2>
                            <div class="flex flex-wrap gap-4">
                                <select class="border rounded-lg px-3 py-2" id="filterType">
                                    <option value="">All Types</option>
                                    <option value="bug">Bug</option>
                                    <option value="story">Story</option>
                                    <option value="task">Task</option>
                                    <option value="epic">Epic</option>
                                </select>
                                <select class="border rounded-lg px-3 py-2" id="filterStatus">
                                    <option value="">All Status</option>
                                    <option value="todo">To Do</option>
                                    <option value="progress">In Progress</option>
                                    <option value="review">In Review</option>
                                    <option value="done">Done</option>
                                </select>
                                <select class="border rounded-lg px-3 py-2" id="filterAssignee">
                                    <option value="">All Assignees</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            <table class="min-w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Key</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Summary</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Priority</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assignee</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200" id="issuesTableBody">
                                    <!-- Issues will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Kanban Board Section -->
                <div id="kanban" class="section" style="display: none;">
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-xl font-semibold">Kanban Board</h2>
                            <div class="flex gap-2">
                                <select class="border rounded-lg px-3 py-2" id="kanbanProject">
                                    <option value="">All Projects</option>
                                </select>
                                <select class="border rounded-lg px-3 py-2" id="kanbanSprint">
                                    <option value="">All Sprints</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="flex overflow-x-auto pb-4">
                            <div class="kanban-column" id="todoColumn">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="font-semibold text-gray-700">TO DO</h3>
                                    <span class="bg-gray-200 text-gray-700 px-2 py-1 rounded-full text-sm" id="todoCount">0</span>
                                </div>
                                <div class="space-y-3" id="todoIssues">
                                    <!-- Todo issues will be populated here -->
                                </div>
                            </div>
                            
                            <div class="kanban-column" id="progressColumn">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="font-semibold text-gray-700">IN PROGRESS</h3>
                                    <span class="bg-blue-200 text-blue-700 px-2 py-1 rounded-full text-sm" id="progressCount">0</span>
                                </div>
                                <div class="space-y-3" id="progressIssues">
                                    <!-- Progress issues will be populated here -->
                                </div>
                            </div>
                            
                            <div class="kanban-column" id="reviewColumn">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="font-semibold text-gray-700">IN REVIEW</h3>
                                    <span class="bg-yellow-200 text-yellow-700 px-2 py-1 rounded-full text-sm" id="reviewCount">0</span>
                                </div>
                                <div class="space-y-3" id="reviewIssues">
                                    <!-- Review issues will be populated here -->
                                </div>
                            </div>
                            
                            <div class="kanban-column" id="doneColumn">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="font-semibold text-gray-700">DONE</h3>
                                    <span class="bg-green-200 text-green-700 px-2 py-1 rounded-full text-sm" id="doneCount">0</span>
                                </div>
                                <div class="space-y-3" id="doneIssues">
                                    <!-- Done issues will be populated here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Backlog Section -->
                <div id="backlog" class="section" style="display: none;">
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold mb-4">Product Backlog</h2>
                        
                        <div class="bg-white rounded-lg shadow">
                            <div class="p-6 border-b">
                                <div class="flex justify-between items-center">
                                    <h3 class="font-semibold">Backlog Items</h3>
                                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg" onclick="showCreateIssueModal()">
                                        <i class="fas fa-plus mr-2"></i>Add Item
                                    </button>
                                </div>
                            </div>
                            <div class="p-6">
                                <div id="backlogList" class="space-y-3">
                                    <!-- Backlog items will be populated here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sprints Section -->
                <div id="sprints" class="section" style="display: none;">
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-semibold">Sprint Management</h2>
                            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg" onclick="showCreateSprintModal()">
                                <i class="fas fa-plus mr-2"></i>Create Sprint
                            </button>
                        </div>
                        
                        <div class="space-y-6" id="sprintsList">
                            <!-- Sprints will be populated here -->
                        </div>
                    </div>
                </div>
                
                <!-- Team Section -->
                <div id="team" class="section" style="display: none;">
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-semibold">Team Management</h2>
                            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg" onclick="showAddMemberModal()">
                                <i class="fas fa-user-plus mr-2"></i>Add Member
                            </button>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="teamMembers">
                            <!-- Team members will be populated here -->
                        </div>
                    </div>
                </div>
                
                <!-- Reports Section -->
                <div id="reports" class="section" style="display: none;">
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold mb-6">Reports & Analytics</h2>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                            <div class="bg-white rounded-lg shadow p-6">
                                <h3 class="text-lg font-semibold mb-4">Burndown Chart</h3>
                                <div style="height: 300px;">
                                    <canvas id="burndownChart"></canvas>
                                </div>
                            </div>
                            
                            <div class="bg-white rounded-lg shadow p-6">
                                <h3 class="text-lg font-semibold mb-4">Velocity Chart</h3>
                                <div style="height: 300px;">
                                    <canvas id="velocityChart"></canvas>
                                </div>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <div class="bg-white rounded-lg shadow p-6">
                                <h3 class="text-lg font-semibold mb-4">Team Performance</h3>
                                <div style="height: 300px;">
                                    <canvas id="teamPerformanceChart"></canvas>
                                </div>
                            </div>
                            
                            <div class="bg-white rounded-lg shadow p-6">
                                <h3 class="text-lg font-semibold mb-4">Issue Resolution Time</h3>
                                <div style="height: 300px;">
                                    <canvas id="resolutionTimeChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    
    <!-- Create Issue Modal -->
    <div id="createIssueModal" class="modal">
        <div class="modal-content p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold">Create Issue</h3>
                <button onclick="hideModal('createIssueModal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="createIssueForm" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Issue Type</label>
                        <select id="issueType" class="w-full border rounded-lg px-3 py-2" required>
                            <option value="story">Story</option>
                            <option value="bug">Bug</option>
                            <option value="task">Task</option>
                            <option value="epic">Epic</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Priority</label>
                        <select id="issuePriority" class="w-full border rounded-lg px-3 py-2" required>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="critical">Critical</option>
                        </select>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Summary</label>
                    <input type="text" id="issueSummary" class="w-full border rounded-lg px-3 py-2" placeholder="Brief description of the issue" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="issueDescription" class="w-full border rounded-lg px-3 py-2 h-32" placeholder="Detailed description of the issue"></textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Assignee</label>
                        <select id="issueAssignee" class="w-full border rounded-lg px-3 py-2">
                            <option value="">Unassigned</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Story Points</label>
                        <select id="issueStoryPoints" class="w-full border rounded-lg px-3 py-2">
                            <option value="">Not set</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="5">5</option>
                            <option value="8">8</option>
                            <option value="13">13</option>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Project</label>
                        <select id="issueProject" class="w-full border rounded-lg px-3 py-2" required>
                            <option value="">Select Project</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sprint</label>
                        <select id="issueSprint" class="w-full border rounded-lg px-3 py-2">
                            <option value="">Backlog</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" onclick="hideModal('createIssueModal')" class="px-6 py-2 border rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Create Issue
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Create Project Modal -->
    <div id="createProjectModal" class="modal">
        <div class="modal-content p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold">Create Project</h3>
                <button onclick="hideModal('createProjectModal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="createProjectForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Project Name</label>
                    <input type="text" id="projectName" class="w-full border rounded-lg px-3 py-2" placeholder="Enter project name" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Project Key</label>
                    <input type="text" id="projectKey" class="w-full border rounded-lg px-3 py-2" placeholder="e.g., PROJ" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="projectDescription" class="w-full border rounded-lg px-3 py-2 h-24" placeholder="Project description"></textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Project Lead</label>
                        <select id="projectLead" class="w-full border rounded-lg px-3 py-2" required>
                            <option value="">Select Lead</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Project Type</label>
                        <select id="projectType" class="w-full border rounded-lg px-3 py-2" required>
                            <option value="research">Research Project</option>
                            <option value="software">Software Development</option>
                            <option value="thesis">Thesis Project</option>
                            <option value="publication">Publication</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" onclick="hideModal('createProjectModal')" class="px-6 py-2 border rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Create Project
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Create Sprint Modal -->
    <div id="createSprintModal" class="modal">
        <div class="modal-content p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold">Create Sprint</h3>
                <button onclick="hideModal('createSprintModal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="createSprintForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sprint Name</label>
                    <input type="text" id="sprintName" class="w-full border rounded-lg px-3 py-2" placeholder="Sprint 1" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sprint Goal</label>
                    <textarea id="sprintGoal" class="w-full border rounded-lg px-3 py-2 h-20" placeholder="What do you want to achieve in this sprint?"></textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                        <input type="date" id="sprintStartDate" class="w-full border rounded-lg px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                        <input type="date" id="sprintEndDate" class="w-full border rounded-lg px-3 py-2" required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Project</label>
                    <select id="sprintProject" class="w-full border rounded-lg px-3 py-2" required>
                        <option value="">Select Project</option>
                    </select>
                </div>
                
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" onclick="hideModal('createSprintModal')" class="px-6 py-2 border rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Create Sprint
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Issue Detail Modal -->
    <div id="issueDetailModal" class="modal">
        <div class="modal-content p-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h3 class="text-xl font-semibold" id="issueDetailTitle"></h3>
                    <p class="text-gray-600" id="issueDetailKey"></p>
                </div>
                <button onclick="hideModal('issueDetailModal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2">
                    <div class="space-y-6">
                        <div>
                            <h4 class="font-semibold mb-2">Description</h4>
                            <div id="issueDetailDescription" class="text-gray-700"></div>
                        </div>
                        
                        <div>
                            <h4 class="font-semibold mb-2">Comments</h4>
                            <div id="issueComments" class="space-y-3 mb-4">
                                <!-- Comments will be populated here -->
                            </div>
                            <div class="flex space-x-2">
                                <input type="text" id="newComment" class="flex-1 border rounded-lg px-3 py-2" placeholder="Add a comment...">
                                <button onclick="addComment()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                    Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select id="issueDetailStatus" class="w-full border rounded-lg px-3 py-2" onchange="updateIssueStatus()">
                                <option value="todo">To Do</option>
                                <option value="progress">In Progress</option>
                                <option value="review">In Review</option>
                                <option value="done">Done</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Assignee</label>
                            <select id="issueDetailAssignee" class="w-full border rounded-lg px-3 py-2" onchange="updateIssueAssignee()">
                                <option value="">Unassigned</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                            <select id="issueDetailPriority" class="w-full border rounded-lg px-3 py-2" onchange="updateIssuePriority()">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="critical">Critical</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Story Points</label>
                            <select id="issueDetailStoryPoints" class="w-full border rounded-lg px-3 py-2" onchange="updateIssueStoryPoints()">
                                <option value="">Not set</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="5">5</option>
                                <option value="8">8</option>
                                <option value="13">13</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Sprint</label>
                            <select id="issueDetailSprint" class="w-full border rounded-lg px-3 py-2" onchange="updateIssueSprint()">
                                <option value="">Backlog</option>
                            </select>
                        </div>
                        
                        <div class="pt-4 border-t">
                            <button onclick="deleteIssue()" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                                <i class="fas fa-trash mr-2"></i>Delete Issue
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Global variables
        let currentIssueId = null;
        let projects = [];
        let issues = [];
        let sprints = [];
        let teamMembers = [];
        let charts = {};
        
        // Initialize the application
        document.addEventListener('DOMContentLoaded', function() {
            initializeData();
            initializeEventListeners();
            initializeCharts();
            loadDashboard();
            initializeKanban();
        });
        
        // Initialize sample data
        function initializeData() {
            // Load data from localStorage or create sample data
            projects = JSON.parse(localStorage.getItem('jiraProjects')) || [
                {
                    id: 1,
                    name: 'Academic Research Portal',
                    key: 'ARP',
                    description: 'Development of academic research management portal',
                    lead: 'Dr. Ahmed Al-Sa\'di',
                    type: 'software',
                    createdAt: new Date().toISOString()
                },
                {
                    id: 2,
                    name: 'Student Thesis Management',
                    key: 'STM',
                    description: 'System for managing student thesis processes',
                    lead: 'Prof. Sarah Chen',
                    type: 'software',
                    createdAt: new Date().toISOString()
                }
            ];
            
            teamMembers = JSON.parse(localStorage.getItem('jiraTeamMembers')) || [
                { id: 1, name: 'Dr. Ahmed Al-Sa\'di', email: 'ahmed@university.edu', avatar: 'DA', color: 'blue' },
                { id: 2, name: 'Prof. Sarah Chen', email: 'sarah@university.edu', avatar: 'SC', color: 'green' },
                { id: 3, name: 'Dr. Michael Zhang', email: 'michael@university.edu', avatar: 'MZ', color: 'yellow' },
                { id: 4, name: 'Dr. Lisa Rodriguez', email: 'lisa@university.edu', avatar: 'LR', color: 'red' },
                { id: 5, name: 'Prof. David Kim', email: 'david@university.edu', avatar: 'DK', color: 'purple' }
            ];
            
            sprints = JSON.parse(localStorage.getItem('jiraSprints')) || [
                {
                    id: 1,
                    name: 'Sprint 1',
                    goal: 'Complete user authentication and basic dashboard',
                    startDate: '2024-01-15',
                    endDate: '2024-01-29',
                    projectId: 1,
                    status: 'active'
                }
            ];
            
            issues = JSON.parse(localStorage.getItem('jiraIssues')) || [
                {
                    id: 1,
                    key: 'ARP-1',
                    summary: 'Implement user authentication system',
                    description: 'Create secure login/logout functionality with role-based access control',
                    type: 'story',
                    priority: 'high',
                    status: 'progress',
                    assignee: 'Dr. Ahmed Al-Sa\'di',
                    storyPoints: 8,
                    projectId: 1,
                    sprintId: 1,
                    createdAt: new Date().toISOString(),
                    comments: []
                },
                {
                    id: 2,
                    key: 'ARP-2',
                    summary: 'Design dashboard layout',
                    description: 'Create responsive dashboard with key metrics and navigation',
                    type: 'task',
                    priority: 'medium',
                    status: 'todo',
                    assignee: 'Prof. Sarah Chen',
                    storyPoints: 5,
                    projectId: 1,
                    sprintId: 1,
                    createdAt: new Date().toISOString(),
                    comments: []
                },
                {
                    id: 3,
                    key: 'ARP-3',
                    summary: 'Fix login form validation bug',
                    description: 'Login form not properly validating email format',
                    type: 'bug',
                    priority: 'high',
                    status: 'review',
                    assignee: 'Dr. Michael Zhang',
                    storyPoints: 3,
                    projectId: 1,
                    sprintId: 1,
                    createdAt: new Date().toISOString(),
                    comments: []
                },
                {
                    id: 4,
                    key: 'STM-1',
                    summary: 'Student registration system',
                    description: 'Allow students to register and submit thesis proposals',
                    type: 'epic',
                    priority: 'critical',
                    status: 'done',
                    assignee: 'Dr. Lisa Rodriguez',
                    storyPoints: 13,
                    projectId: 2,
                    sprintId: null,
                    createdAt: new Date().toISOString(),
                    comments: []
                }
            ];
            
            // Save to localStorage
            saveData();
        }
        
        // Save data to localStorage
        function saveData() {
            localStorage.setItem('jiraProjects', JSON.stringify(projects));
            localStorage.setItem('jiraTeamMembers', JSON.stringify(teamMembers));
            localStorage.setItem('jiraSprints', JSON.stringify(sprints));
            localStorage.setItem('jiraIssues', JSON.stringify(issues));
        }
        
        // Initialize event listeners
        function initializeEventListeners() {
            // Navigation
            document.querySelectorAll('.nav-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const section = this.getAttribute('data-section');
                    showSection(section);
                });
            });
            
            // Forms
            document.getElementById('createIssueForm').addEventListener('submit', handleCreateIssue);
            document.getElementById('createProjectForm').addEventListener('submit', handleCreateProject);
            document.getElementById('createSprintForm').addEventListener('submit', handleCreateSprint);
            
            // Filters
            document.getElementById('filterType').addEventListener('change', filterIssues);
            document.getElementById('filterStatus').addEventListener('change', filterIssues);
            document.getElementById('filterAssignee').addEventListener('change', filterIssues);
        }
        
        // Initialize charts
        function initializeCharts() {
            // Sprint Progress Chart
            const sprintCtx = document.getElementById('sprintChart').getContext('2d');
            charts.sprintChart = new Chart(sprintCtx, {
                type: 'line',
                data: {
                    labels: ['Day 1', 'Day 3', 'Day 5', 'Day 7', 'Day 9', 'Day 11', 'Day 13'],
                    datasets: [{
                        label: 'Remaining Story Points',
                        data: [40, 35, 30, 25, 20, 15, 10],
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
            
            // Issue Types Chart
            const issueTypeCtx = document.getElementById('issueTypeChart').getContext('2d');
            charts.issueTypeChart = new Chart(issueTypeCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Story', 'Bug', 'Task', 'Epic'],
                    datasets: [{
                        data: [12, 5, 8, 3],
                        backgroundColor: ['#10b981', '#ef4444', '#f59e0b', '#8b5cf6']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }
        
        // Initialize Kanban board
        function initializeKanban() {
            const columns = ['todoIssues', 'progressIssues', 'reviewIssues', 'doneIssues'];
            
            columns.forEach(columnId => {
                new Sortable(document.getElementById(columnId), {
                    group: 'kanban',
                    animation: 150,
                    onEnd: function(evt) {
                        const issueId = parseInt(evt.item.getAttribute('data-issue-id'));
                        const newStatus = evt.to.id.replace('Issues', '').replace('todo', 'todo').replace('progress', 'progress').replace('review', 'review').replace('done', 'done');
                        updateIssueStatusInKanban(issueId, newStatus);
                    }
                });
            });
        }
        
        // Show section
        function showSection(sectionName) {
            // Update navigation
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('active');
            });
            document.querySelector(`[data-section="${sectionName}"]`).classList.add('active');
            
            // Update page title
            const titles = {
                dashboard: 'Dashboard',
                projects: 'Projects',
                issues: 'Issues',
                kanban: 'Kanban Board',
                backlog: 'Product Backlog',
                sprints: 'Sprint Management',
                team: 'Team Management',
                reports: 'Reports & Analytics'
            };
            document.getElementById('pageTitle').textContent = titles[sectionName];
            
            // Show section
            document.querySelectorAll('.section').forEach(section => {
                section.style.display = 'none';
            });
            document.getElementById(sectionName).style.display = 'block';
            
            // Load section data
            switch(sectionName) {
                case 'dashboard':
                    loadDashboard();
                    break;
                case 'projects':
                    loadProjects();
                    break;
                case 'issues':
                    loadIssues();
                    break;
                case 'kanban':
                    loadKanban();
                    break;
                case 'backlog':
                    loadBacklog();
                    break;
                case 'sprints':
                    loadSprints();
                    break;
                case 'team':
                    loadTeam();
                    break;
                case 'reports':
                    loadReports();
                    break;
            }
        }
        
        // Load dashboard
        function loadDashboard() {
            const totalIssues = issues.length;
            const completedIssues = issues.filter(i => i.status === 'done').length;
            const activeIssues = issues.filter(i => i.status === 'progress').length;
            const blockedIssues = issues.filter(i => i.priority === 'critical' && i.status !== 'done').length;
            
            document.getElementById('totalIssues').textContent = totalIssues;
            document.getElementById('completedIssues').textContent = completedIssues;
            document.getElementById('activeIssues').textContent = activeIssues;
            document.getElementById('blockedIssues').textContent = blockedIssues;
            
            // Load recent activity
            loadRecentActivity();
        }
        
        // Load recent activity
        function loadRecentActivity() {
            const container = document.getElementById('recentActivity');
            const recentIssues = issues.slice(-5).reverse();
            
            container.innerHTML = recentIssues.map(issue => `
                <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                    <i class="fas fa-${getIssueTypeIcon(issue.type)} text-${getIssueTypeColor(issue.type)}-500"></i>
                    <div class="flex-1">
                        <p class="text-sm font-medium">${issue.summary}</p>
                        <p class="text-xs text-gray-500">${issue.key} • ${issue.assignee || 'Unassigned'}</p>
                    </div>
                    <span class="text-xs text-gray-500">${formatDate(issue.createdAt)}</span>
                </div>
            `).join('');
        }
        
        // Load projects
        function loadProjects() {
            const container = document.getElementById('projectsList');
            
            container.innerHTML = projects.map(project => `
                <div class="jira-card bg-white p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">${project.name}</h3>
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">${project.key}</span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">${project.description}</p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span><i class="fas fa-user mr-1"></i>${project.lead}</span>
                        <span>${getProjectIssueCount(project.id)} issues</span>
                    </div>
                </div>
            `).join('');
        }
        
        // Load issues
        function loadIssues() {
            populateFilters();
            renderIssuesTable();
        }
        
        // Populate filter dropdowns
        function populateFilters() {
            const assigneeFilter = document.getElementById('filterAssignee');
            assigneeFilter.innerHTML = '<option value="">All Assignees</option>' +
                [...new Set(issues.map(i => i.assignee).filter(a => a))]
                    .map(assignee => `<option value="${assignee}">${assignee}</option>`)
                    .join('');
        }
        
        // Render issues table
        function renderIssuesTable() {
            const tbody = document.getElementById('issuesTableBody');
            const filteredIssues = getFilteredIssues();
            
            tbody.innerHTML = filteredIssues.map(issue => `
                <tr class="hover:bg-gray-50 cursor-pointer" onclick="showIssueDetail(${issue.id})">
                    <td class="px-6 py-4">
                        <i class="fas fa-${getIssueTypeIcon(issue.type)} text-${getIssueTypeColor(issue.type)}-500"></i>
                    </td>
                    <td class="px-6 py-4 text-blue-600 font-medium">${issue.key}</td>
                    <td class="px-6 py-4">${issue.summary}</td>
                    <td class="px-6 py-4">
                        <i class="fas fa-arrow-up priority-${issue.priority}"></i>
                        <span class="priority-${issue.priority} capitalize">${issue.priority}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium status-${issue.status} capitalize">
                            ${issue.status.replace('progress', 'in progress').replace('todo', 'to do')}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        ${issue.assignee ? `
                            <div class="flex items-center">
                                <div class="avatar avatar-sm avatar-${getAvatarColor(issue.assignee)} mr-2">
                                    ${getInitials(issue.assignee)}
                                </div>
                                ${issue.assignee}
                            </div>
                        ` : 'Unassigned'}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <button onclick="event.stopPropagation(); editIssue(${issue.id})" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="event.stopPropagation(); deleteIssue(${issue.id})" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }
        
        // Load Kanban board
        function loadKanban() {
            const statusColumns = {
                todo: 'todoIssues',
                progress: 'progressIssues',
                review: 'reviewIssues',
                done: 'doneIssues'
            };
            
            // Clear columns
            Object.values(statusColumns).forEach(columnId => {
                document.getElementById(columnId).innerHTML = '';
            });
            
            // Populate columns
            issues.forEach(issue => {
                const columnId = statusColumns[issue.status];
                if (columnId) {
                    document.getElementById(columnId).innerHTML += createIssueCard(issue);
                }
            });
            
            // Update counts
            Object.keys(statusColumns).forEach(status => {
                const count = issues.filter(i => i.status === status).length;
                document.getElementById(status + 'Count').textContent = count;
            });
        }
        
        // Create issue card for Kanban
        function createIssueCard(issue) {
            return `
                <div class="issue-card ${issue.type}" data-issue-id="${issue.id}" onclick="showIssueDetail(${issue.id})">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-medium text-blue-600">${issue.key}</span>
                        <i class="fas fa-${getIssueTypeIcon(issue.type)} text-${getIssueTypeColor(issue.type)}-500"></i>
                    </div>
                    <h4 class="text-sm font-medium mb-2">${issue.summary}</h4>
                    <div class="flex items-center justify-between">
                        <i class="fas fa-arrow-up priority-${issue.priority}"></i>
                        ${issue.assignee ? `
                            <div class="avatar avatar-sm avatar-${getAvatarColor(issue.assignee)}">
                                ${getInitials(issue.assignee)}
                            </div>
                        ` : ''}
                        ${issue.storyPoints ? `<span class="text-xs bg-gray-200 px-2 py-1 rounded">${issue.storyPoints}</span>` : ''}
                    </div>
                </div>
            `;
        }
        
        // Load backlog
        function loadBacklog() {
            const container = document.getElementById('backlogList');
            const backlogIssues = issues.filter(i => !i.sprintId);
            
            container.innerHTML = backlogIssues.map(issue => `
                <div class="issue-card ${issue.type}" onclick="showIssueDetail(${issue.id})">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-${getIssueTypeIcon(issue.type)} text-${getIssueTypeColor(issue.type)}-500"></i>
                            <span class="text-sm font-medium text-blue-600">${issue.key}</span>
                        </div>
                        <i class="fas fa-arrow-up priority-${issue.priority}"></i>
                    </div>
                    <h4 class="text-sm font-medium mb-2">${issue.summary}</h4>
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span>${issue.assignee || 'Unassigned'}</span>
                        ${issue.storyPoints ? `<span class="bg-gray-200 px-2 py-1 rounded">${issue.storyPoints} pts</span>` : ''}
                    </div>
                </div>
            `).join('');
        }
        
        // Load sprints
        function loadSprints() {
            const container = document.getElementById('sprintsList');
            
            container.innerHTML = sprints.map(sprint => {
                const sprintIssues = issues.filter(i => i.sprintId === sprint.id);
                const completedIssues = sprintIssues.filter(i => i.status === 'done');
                const progress = sprintIssues.length > 0 ? Math.round((completedIssues.length / sprintIssues.length) * 100) : 0;
                
                return `
                    <div class="sprint-card ${sprint.status === 'active' ? 'active' : ''}">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-semibold">${sprint.name}</h3>
                                <p class="text-sm text-gray-600">${sprint.goal}</p>
                            </div>
                            <div class="flex space-x-2">
                                ${sprint.status === 'active' ? 
                                    '<span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs">Active</span>' :
                                    '<span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-xs">Planned</span>'
                                }
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="flex justify-between text-sm mb-1">
                                <span>Progress</span>
                                <span>${completedIssues.length}/${sprintIssues.length} issues completed</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full" style="width: ${progress}%"></div>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-600">Start Date:</span>
                                <span class="font-medium">${formatDate(sprint.startDate)}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">End Date:</span>
                                <span class="font-medium">${formatDate(sprint.endDate)}</span>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t">
                            <h4 class="font-medium mb-2">Sprint Issues</h4>
                            <div class="space-y-2 max-h-32 overflow-y-auto">
                                ${sprintIssues.map(issue => `
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-blue-600">${issue.key}</span>
                                        <span class="px-2 py-1 rounded text-xs status-${issue.status}">
                                            ${issue.status.charAt(0).toUpperCase() + issue.status.slice(1)}
                                        </span>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }
        
        // Load team
        function loadTeam() {
            const container = document.getElementById('teamMembers');
            
            container.innerHTML = teamMembers.map(member => {
                const memberIssues = issues.filter(i => i.assignee === member.name);
                const completedIssues = memberIssues.filter(i => i.status === 'done');
                
                return `
                    <div class="jira-card bg-white p-6">
                        <div class="flex items-center mb-4">
                            <div class="avatar avatar-lg avatar-${member.color} mr-4">
                                ${member.avatar}
                            </div>
                            <div>
                                <h3 class="font-semibold">${member.name}</h3>
                                <p class="text-sm text-gray-600">${member.email}</p>
                            </div>
                        </div>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between text-sm">
                                <span>Assigned Issues:</span>
                                <span class="font-medium">${memberIssues.length}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>Completed:</span>
                                <span class="font-medium">${completedIssues.length}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>Completion Rate:</span>
                                <span class="font-medium">${memberIssues.length > 0 ? Math.round((completedIssues.length / memberIssues.length) * 100) : 0}%</span>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t">
                            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                                View Issues
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        }
        
        // Load reports
        function loadReports() {
            initializeReportCharts();
        }
        
        // Initialize report charts
        function initializeReportCharts() {
            // Burndown Chart
            const burndownCtx = document.getElementById('burndownChart').getContext('2d');
            if (charts.burndownChart) charts.burndownChart.destroy();
            charts.burndownChart = new Chart(burndownCtx, {
                type: 'line',
                data: {
                    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                    datasets: [{
                        label: 'Ideal Burndown',
                        data: [40, 30, 20, 10],
                        borderColor: '#94a3b8',
                        borderDash: [5, 5]
                    }, {
                        label: 'Actual Burndown',
                        data: [40, 25, 15, 5],
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
            
            // Velocity Chart
            const velocityCtx = document.getElementById('velocityChart').getContext('2d');
            if (charts.velocityChart) charts.velocityChart.destroy();
            charts.velocityChart = new Chart(velocityCtx, {
                type: 'bar',
                data: {
                    labels: ['Sprint 1', 'Sprint 2', 'Sprint 3', 'Sprint 4'],
                    datasets: [{
                        label: 'Completed Story Points',
                        data: [23, 28, 25, 30],
                        backgroundColor: '#10b981'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
            
            // Team Performance Chart
            const teamPerfCtx = document.getElementById('teamPerformanceChart').getContext('2d');
            if (charts.teamPerformanceChart) charts.teamPerformanceChart.destroy();
            charts.teamPerformanceChart = new Chart(teamPerfCtx, {
                type: 'radar',
                data: {
                    labels: ['Velocity', 'Quality', 'Collaboration', 'Innovation', 'Delivery'],
                    datasets: [{
                        label: 'Team Performance',
                        data: [85, 90, 78, 92, 88],
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.2)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: { beginAtZero: true, max: 100 }
                    }
                }
            });
            
            // Resolution Time Chart
            const resolutionCtx = document.getElementById('resolutionTimeChart').getContext('2d');
            if (charts.resolutionTimeChart) charts.resolutionTimeChart.destroy();
            charts.resolutionTimeChart = new Chart(resolutionCtx, {
                type: 'bar',
                data: {
                    labels: ['Bug', 'Story', 'Task', 'Epic'],
                    datasets: [{
                        label: 'Average Resolution Time (days)',
                        data: [2.5, 5.2, 3.1, 12.8],
                        backgroundColor: ['#ef4444', '#10b981', '#f59e0b', '#8b5cf6']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }
        
        // Modal functions
        function showModal(modalId) {
            document.getElementById(modalId).classList.add('show');
            if (modalId === 'createIssueModal') {
                populateCreateIssueForm();
            } else if (modalId === 'createProjectModal') {
                populateCreateProjectForm();
            } else if (modalId === 'createSprintModal') {
                populateCreateSprintForm();
            }
        }
        
        function hideModal(modalId) {
            document.getElementById(modalId).classList.remove('show');
        }
        
        function showCreateIssueModal() {
            showModal('createIssueModal');
        }
        
        function showCreateProjectModal() {
            showModal('createProjectModal');
        }
        
        function showCreateSprintModal() {
            showModal('createSprintModal');
        }
        
        // Populate form dropdowns
        function populateCreateIssueForm() {
            const assigneeSelect = document.getElementById('issueAssignee');
            const projectSelect = document.getElementById('issueProject');
            const sprintSelect = document.getElementById('issueSprint');
            
            assigneeSelect.innerHTML = '<option value="">Unassigned</option>' +
                teamMembers.map(m => `<option value="${m.name}">${m.name}</option>`).join('');
            
            projectSelect.innerHTML = '<option value="">Select Project</option>' +
                projects.map(p => `<option value="${p.id}">${p.name}</option>`).join('');
            
            sprintSelect.innerHTML = '<option value="">Backlog</option>' +
                sprints.map(s => `<option value="${s.id}">${s.name}</option>`).join('');
        }
        
        function populateCreateProjectForm() {
            const leadSelect = document.getElementById('projectLead');
            leadSelect.innerHTML = '<option value="">Select Lead</option>' +
                teamMembers.map(m => `<option value="${m.name}">${m.name}</option>`).join('');
        }
        
        function populateCreateSprintForm() {
            const projectSelect = document.getElementById('sprintProject');
            projectSelect.innerHTML = '<option value="">Select Project</option>' +
                projects.map(p => `<option value="${p.id}">${p.name}</option>`).join('');
        }
        
        // Form handlers
        function handleCreateIssue(e) {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const projectId = parseInt(document.getElementById('issueProject').value);
            const project = projects.find(p => p.id === projectId);
            
            const newIssue = {
                id: Math.max(...issues.map(i => i.id), 0) + 1,
                key: `${project.key}-${getNextIssueNumber(projectId)}`,
                summary: document.getElementById('issueSummary').value,
                description: document.getElementById('issueDescription').value,
                type: document.getElementById('issueType').value,
                priority: document.getElementById('issuePriority').value,
                status: 'todo',
                assignee: document.getElementById('issueAssignee').value || null,
                storyPoints: document.getElementById('issueStoryPoints').value || null,
                projectId: projectId,
                sprintId: parseInt(document.getElementById('issueSprint').value) || null,
                createdAt: new Date().toISOString(),
                comments: []
            };
            
            issues.push(newIssue);
            saveData();
            hideModal('createIssueModal');
            showNotification('Issue created successfully!', 'success');
            
            // Refresh current view
            const currentSection = document.querySelector('.nav-item.active').getAttribute('data-section');
            showSection(currentSection);
        }
        
        function handleCreateProject(e) {
            e.preventDefault();
            
            const newProject = {
                id: Math.max(...projects.map(p => p.id), 0) + 1,
                name: document.getElementById('projectName').value,
                key: document.getElementById('projectKey').value.toUpperCase(),
                description: document.getElementById('projectDescription').value,
                lead: document.getElementById('projectLead').value,
                type: document.getElementById('projectType').value,
                createdAt: new Date().toISOString()
            };
            
            projects.push(newProject);
            saveData();
            hideModal('createProjectModal');
            showNotification('Project created successfully!', 'success');
            loadProjects();
        }
        
        function handleCreateSprint(e) {
            e.preventDefault();
            
            const newSprint = {
                id: Math.max(...sprints.map(s => s.id), 0) + 1,
                name: document.getElementById('sprintName').value,
                goal: document.getElementById('sprintGoal').value,
                startDate: document.getElementById('sprintStartDate').value,
                endDate: document.getElementById('sprintEndDate').value,
                projectId: parseInt(document.getElementById('sprintProject').value),
                status: 'planned'
            };
            
            sprints.push(newSprint);
            saveData();
            hideModal('createSprintModal');
            showNotification('Sprint created successfully!', 'success');
            loadSprints();
        }
        
        // Issue detail modal
        function showIssueDetail(issueId) {
            currentIssueId = issueId;
            const issue = issues.find(i => i.id === issueId);
            
            document.getElementById('issueDetailTitle').textContent = issue.summary;
            document.getElementById('issueDetailKey').textContent = issue.key;
            document.getElementById('issueDetailDescription').textContent = issue.description || 'No description provided.';
            document.getElementById('issueDetailStatus').value = issue.status;
            document.getElementById('issueDetailPriority').value = issue.priority;
            document.getElementById('issueDetailStoryPoints').value = issue.storyPoints || '';
            
            // Populate assignee dropdown
            const assigneeSelect = document.getElementById('issueDetailAssignee');
            assigneeSelect.innerHTML = '<option value="">Unassigned</option>' +
                teamMembers.map(m => `<option value="${m.name}" ${m.name === issue.assignee ? 'selected' : ''}>${m.name}</option>`).join('');
            
            // Populate sprint dropdown
            const sprintSelect = document.getElementById('issueDetailSprint');
            sprintSelect.innerHTML = '<option value="">Backlog</option>' +
                sprints.map(s => `<option value="${s.id}" ${s.id === issue.sprintId ? 'selected' : ''}>${s.name}</option>`).join('');
            
            // Load comments
            loadIssueComments(issue);
            
            showModal('issueDetailModal');
        }
        
        // Load issue comments
        function loadIssueComments(issue) {
            const container = document.getElementById('issueComments');
            container.innerHTML = issue.comments.map(comment => `
                <div class="border-l-4 border-blue-500 pl-4 py-2">
                    <div class="flex items-center space-x-2 mb-1">
                        <div class="avatar avatar-sm avatar-${getAvatarColor(comment.author)}">
                            ${getInitials(comment.author)}
                        </div>
                        <span class="font-medium text-sm">${comment.author}</span>
                        <span class="text-xs text-gray-500">${formatDate(comment.createdAt)}</span>
                    </div>
                    <p class="text-sm text-gray-700">${comment.text}</p>
                </div>
            `).join('');
        }
        
        // Add comment
        function addComment() {
            const commentText = document.getElementById('newComment').value.trim();
            if (!commentText) return;
            
            const issue = issues.find(i => i.id === currentIssueId);
            const newComment = {
                id: Math.max(...(issue.comments.map(c => c.id) || [0]), 0) + 1,
                text: commentText,
                author: 'Dr. Ahmed Al-Sa\'di',
                createdAt: new Date().toISOString()
            };
            
            issue.comments.push(newComment);
            saveData();
            loadIssueComments(issue);
            document.getElementById('newComment').value = '';
            showNotification('Comment added successfully!', 'success');
        }
        
        // Update issue functions
        function updateIssueStatus() {
            const newStatus = document.getElementById('issueDetailStatus').value;
            const issue = issues.find(i => i.id === currentIssueId);
            issue.status = newStatus;
            saveData();
            showNotification('Issue status updated!', 'success');
        }
        
        function updateIssueAssignee() {
            const newAssignee = document.getElementById('issueDetailAssignee').value;
            const issue = issues.find(i => i.id === currentIssueId);
            issue.assignee = newAssignee || null;
            saveData();
            showNotification('Issue assignee updated!', 'success');
        }
        
        function updateIssuePriority() {
            const newPriority = document.getElementById('issueDetailPriority').value;
            const issue = issues.find(i => i.id === currentIssueId);
            issue.priority = newPriority;
            saveData();
            showNotification('Issue priority updated!', 'success');
        }
        
        function updateIssueStoryPoints() {
            const newStoryPoints = document.getElementById('issueDetailStoryPoints').value;
            const issue = issues.find(i => i.id === currentIssueId);
            issue.storyPoints = newStoryPoints || null;
            saveData();
            showNotification('Story points updated!', 'success');
        }
        
        function updateIssueSprint() {
            const newSprintId = parseInt(document.getElementById('issueDetailSprint').value) || null;
            const issue = issues.find(i => i.id === currentIssueId);
            issue.sprintId = newSprintId;
            saveData();
            showNotification('Issue sprint updated!', 'success');
        }
        
        // Delete issue
        function deleteIssue(issueId = currentIssueId) {
            if (confirm('Are you sure you want to delete this issue?')) {
                issues = issues.filter(i => i.id !== issueId);
                saveData();
                hideModal('issueDetailModal');
                showNotification('Issue deleted successfully!', 'success');
                
                // Refresh current view
                const currentSection = document.querySelector('.nav-item.active').getAttribute('data-section');
                showSection(currentSection);
            }
        }
        
        // Kanban drag and drop
        function updateIssueStatusInKanban(issueId, newStatus) {
            const issue = issues.find(i => i.id === issueId);
            const statusMap = {
                todo: 'todo',
                progress: 'progress',
                review: 'review',
                done: 'done'
            };
            
            issue.status = statusMap[newStatus];
            saveData();
            showNotification(`Issue moved to ${newStatus}!`, 'success');
            loadKanban();
        }
        
        // Filter issues
        function filterIssues() {
            renderIssuesTable();
        }
        
        function getFilteredIssues() {
            const typeFilter = document.getElementById('filterType').value;
            const statusFilter = document.getElementById('filterStatus').value;
            const assigneeFilter = document.getElementById('filterAssignee').value;
            
            return issues.filter(issue => {
                if (typeFilter && issue.type !== typeFilter) return false;
                if (statusFilter && issue.status !== statusFilter) return false;
                if (assigneeFilter && issue.assignee !== assigneeFilter) return false;
                return true;
            });
        }
        
        // Utility functions
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('collapsed');
            
            const sidebarTexts = document.querySelectorAll('.sidebar-text');
            sidebarTexts.forEach(text => {
                text.style.display = sidebar.classList.contains('collapsed') ? 'none' : 'block';
            });
        }
        
        function showNotification(message, type = 'info') {
            const notification = document.getElementById('notification');
            notification.textContent = message;
            notification.className = `notification ${type} show`;
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }
        
        function getIssueTypeIcon(type) {
            const icons = {
                bug: 'bug',
                story: 'bookmark',
                task: 'tasks',
                epic: 'flag'
            };
            return icons[type] || 'ticket-alt';
        }
        
        function getIssueTypeColor(type) {
            const colors = {
                bug: 'red',
                story: 'green',
                task: 'yellow',
                epic: 'purple'
            };
            return colors[type] || 'blue';
        }
        
        function getAvatarColor(name) {
            const colors = ['blue', 'green', 'yellow', 'red', 'purple', 'pink'];
            const index = name.split('').reduce((acc, char) => acc + char.charCodeAt(0), 0);
            return colors[index % colors.length];
        }
        
        function getInitials(name) {
            return name.split(' ').map(n => n[0]).join('').toUpperCase();
        }
        
        function formatDate(dateString) {
            return new Date(dateString).toLocaleDateString();
        }
        
        function getProjectIssueCount(projectId) {
            return issues.filter(i => i.projectId === projectId).length;
        }
        
        function getNextIssueNumber(projectId) {
            const projectIssues = issues.filter(i => i.projectId === projectId);
            return projectIssues.length + 1;
        }
        
        // PHP Backend Code (commented for demonstration)
        /*
        <?php
        // Database connection
        $servername = "localhost";
        $username = "your_username";
        $password = "your_password";
        $dbname = "academic_jira";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // API endpoints
        switch($_GET['action']) {
            case 'getIssues':
                $result = $conn->query("SELECT * FROM issues ORDER BY created_at DESC");
                echo json_encode($result->fetch_all(MYSQLI_ASSOC));
                break;
                
            case 'createIssue':
                $data = json_decode(file_get_contents('php://input'), true);
                $stmt = $conn->prepare("INSERT INTO issues (key, summary, description, type, priority, status, assignee, story_points, project_id, sprint_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssssssiii", $data['key'], $data['summary'], $data['description'], $data['type'], $data['priority'], $data['status'], $data['assignee'], $data['storyPoints'], $data['projectId'], $data['sprintId']);
                echo json_encode(['success' => $stmt->execute()]);
                break;
                
            case 'updateIssue':
                $data = json_decode(file_get_contents('php://input'), true);
                $stmt = $conn->prepare("UPDATE issues SET summary=?, description=?, type=?, priority=?, status=?, assignee=?, story_points=?, project_id=?, sprint_id=? WHERE id=?");
                $stmt->bind_param("ssssssiiis", $data['summary'], $data['description'], $data['type'], $data['priority'], $data['status'], $data['assignee'], $data['storyPoints'], $data['projectId'], $data['sprintId'], $data['id']);
                echo json_encode(['success' => $stmt->execute()]);
                break;
                
            case 'deleteIssue':
                $id = $_GET['id'];
                $stmt = $conn->prepare("DELETE FROM issues WHERE id=?");
                $stmt->bind_param("i", $id);
                echo json_encode(['success' => $stmt->execute()]);
                break;
        }

        $conn->close();
        ?>

        -- Database Schema
        CREATE TABLE projects (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            key VARCHAR(10) NOT NULL UNIQUE,
            description TEXT,
            lead VARCHAR(255),
            type VARCHAR(50),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE team_members (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE,
            avatar VARCHAR(10),
            color VARCHAR(20),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE sprints (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            goal TEXT,
            start_date DATE,
            end_date DATE,
            project_id INT,
            status VARCHAR(20) DEFAULT 'planned',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (project_id) REFERENCES projects(id)
        );

        CREATE TABLE issues (
            id INT AUTO_INCREMENT PRIMARY KEY,
            key VARCHAR(20) NOT NULL UNIQUE,
            summary VARCHAR(500) NOT NULL,
            description TEXT,
            type VARCHAR(20),
            priority VARCHAR(20),
            status VARCHAR(20) DEFAULT 'todo',
            assignee VARCHAR(255),
            story_points INT,
            project_id INT,
            sprint_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (project_id) REFERENCES projects(id),
            FOREIGN KEY (sprint_id) REFERENCES sprints(id)
        );

        CREATE TABLE issue_comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            issue_id INT,
            author VARCHAR(255),
            text TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (issue_id) REFERENCES issues(id) ON DELETE CASCADE
        );
        */
    </script>
</body>
</html>
