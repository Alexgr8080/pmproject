<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Academic Team Management System - Dr. Ahmed Al-Sa'di</title>
    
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
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1001;
            padding: 1rem;
            border-radius: 0.5rem;
            color: white;
            font-weight: bold;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease;
        }
        
        .notification.show {
            opacity: 1;
            transform: translateX(0);
        }
        
        .notification.success { background-color: #10b981; }
        .notification.warning { background-color: #f59e0b; }
        .notification.error { background-color: #ef4444; }
        .notification.info { background-color: #3b82f6; }
        
        .workload-bar {
            height: 8px;
            background-color: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
        }
        
        .workload-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        
        .workload-low { background-color: #10b981; }
        .workload-medium { background-color: #f59e0b; }
        .workload-high { background-color: #ef4444; }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .tab-btn.active {
            background-color: #4f46e5;
            color: white;
        }
        
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: white;
            font-size: 14px;
        }
        
        .avatar-1 { background: linear-gradient(135deg, #667eea, #764ba2); }
        .avatar-2 { background: linear-gradient(135deg, #f093fb, #f5576c); }
        .avatar-3 { background: linear-gradient(135deg, #4facfe, #00f2fe); }
        .avatar-4 { background: linear-gradient(135deg, #43e97b, #38f9d7); }
        .avatar-5 { background: linear-gradient(135deg, #fa709a, #fee140); }
        .avatar-6 { background: linear-gradient(135deg, #a8edea, #fed6e3); }
        
        .schedule-grid {
            display: grid;
            grid-template-columns: 100px repeat(7, 1fr);
            gap: 1px;
            background-color: #e5e7eb;
        }
        
        .schedule-cell {
            background-color: white;
            padding: 8px;
            min-height: 60px;
            border: 1px solid #e5e7eb;
        }
        
        .schedule-header {
            background-color: #f3f4f6;
            font-weight: 600;
            text-align: center;
        }
        
        .schedule-event {
            background-color: #dbeafe;
            border: 1px solid #3b82f6;
            border-radius: 4px;
            padding: 2px 4px;
            margin: 1px 0;
            font-size: 12px;
            color: #1e40af;
        }
        
        .ai-suggestion {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 1rem;
            border-radius: 8px;
            margin: 0.5rem 0;
        }
        
        .performance-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }
        
        .indicator-excellent { background-color: #10b981; }
        .indicator-good { background-color: #3b82f6; }
        .indicator-average { background-color: #f59e0b; }
        .indicator-needs-improvement { background-color: #ef4444; }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <img src="https://nzqri.co.nz/wp-content/uploads/2023/05/ahmed-300x300.webp" 
                         alt="Dr. Ahmed Al-Sa'di" class="w-12 h-12 rounded-full object-cover">
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Smart Academic Team Management</h1>
                        <p class="text-sm text-gray-600">Dr. Ahmed Al-Sa'di - Academic Tools Hub</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <button id="notificationBtn" class="text-gray-600 hover:text-gray-800 relative">
                            <i class="fas fa-bell text-xl"></i>
                            <span id="notificationBadge" class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center">3</span>
                        </button>
                    </div>
                    
                    <div class="relative">
                        <button id="profileBtn" class="flex items-center space-x-2 text-gray-600 hover:text-gray-800">
                            <div class="avatar avatar-1">DA</div>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Page Header -->
        <div class="text-center mb-8">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">
                AI-Powered Academic Team Management System
            </h2>
            <p class="text-xl text-gray-600 max-w-4xl mx-auto">
                Intelligent workload balancing, performance analytics, and resource optimization for academic departments. 
                Manage 15-20 staff members with AI-driven insights and real-time collaboration tools.
            </p>
        </div>

        <!-- Dashboard Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Staff</p>
                        <p class="text-3xl font-bold text-gray-900" id="totalStaff">18</p>
                        <p class="text-sm text-green-600">+2 this month</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-users text-blue-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Active Projects</p>
                        <p class="text-3xl font-bold text-gray-900" id="activeProjects">47</p>
                        <p class="text-sm text-blue-600">12 critical</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-project-diagram text-green-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Avg. Workload</p>
                        <p class="text-3xl font-bold text-gray-900" id="avgWorkload">72%</p>
                        <p class="text-sm text-yellow-600">Balanced</p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <i class="fas fa-chart-line text-yellow-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Team Efficiency</p>
                        <p class="text-3xl font-bold text-gray-900" id="teamEfficiency">89%</p>
                        <p class="text-sm text-green-600">+5% this week</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-rocket text-purple-600 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="bg-white rounded-lg shadow-md mb-8">
            <div class="border-b">
                <nav class="flex space-x-8 px-6">
                    <button class="tab-btn active py-4 px-2 text-sm font-medium rounded-t-lg" data-tab="dashboard">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </button>
                    <button class="tab-btn py-4 px-2 text-sm font-medium text-gray-500 hover:text-gray-700 rounded-t-lg" data-tab="team">
                        <i class="fas fa-users mr-2"></i>Team Management
                    </button>
                    <button class="tab-btn py-4 px-2 text-sm font-medium text-gray-500 hover:text-gray-700 rounded-t-lg" data-tab="workload">
                        <i class="fas fa-balance-scale mr-2"></i>Workload Balancing
                    </button>
                    <button class="tab-btn py-4 px-2 text-sm font-medium text-gray-500 hover:text-gray-700 rounded-t-lg" data-tab="analytics">
                        <i class="fas fa-chart-bar mr-2"></i>Performance Analytics
                    </button>
                    <button class="tab-btn py-4 px-2 text-sm font-medium text-gray-500 hover:text-gray-700 rounded-t-lg" data-tab="scheduling">
                        <i class="fas fa-calendar-alt mr-2"></i>Staff Scheduling
                    </button>
                    <button class="tab-btn py-4 px-2 text-sm font-medium text-gray-500 hover:text-gray-700 rounded-t-lg" data-tab="resources">
                        <i class="fas fa-cogs mr-2"></i>Resource Management
                    </button>
                </nav>
            </div>

            <!-- Dashboard Tab -->
            <div id="dashboard" class="tab-content active p-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                    <!-- AI Insights Panel -->
                    <div class="lg:col-span-2">
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                <i class="fas fa-brain mr-2 text-purple-600"></i>AI-Powered Insights
                            </h3>
                            
                            <div class="space-y-4" id="aiInsights">
                                <div class="ai-suggestion">
                                    <div class="flex items-start">
                                        <i class="fas fa-lightbulb mr-3 mt-1"></i>
                                        <div>
                                            <h4 class="font-semibold mb-2">Workload Optimization Recommendation</h4>
                                            <p class="text-sm opacity-90">Dr. Sarah Chen has 95% workload capacity. Recommend redistributing 2 research projects to Dr. Emma Wilson (currently at 65%) to maintain optimal performance.</p>
                                            <button class="mt-2 bg-white bg-opacity-20 hover:bg-opacity-30 px-3 py-1 rounded text-sm font-medium transition-all" onclick="applyRecommendation('workload')">
                                                Apply Recommendation
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="ai-suggestion">
                                    <div class="flex items-start">
                                        <i class="fas fa-clock mr-3 mt-1"></i>
                                        <div>
                                            <h4 class="font-semibold mb-2">Meeting Efficiency Alert</h4>
                                            <p class="text-sm opacity-90">Analysis shows 23% of scheduled meetings last week exceeded optimal duration. Suggest implementing 45-minute default meeting slots with 15-minute buffers.</p>
                                            <button class="mt-2 bg-white bg-opacity-20 hover:bg-opacity-30 px-3 py-1 rounded text-sm font-medium transition-all" onclick="applyRecommendation('meetings')">
                                                Optimize Schedule
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="ai-suggestion">
                                    <div class="flex items-start">
                                        <i class="fas fa-trophy mr-3 mt-1"></i>
                                        <div>
                                            <h4 class="font-semibold mb-2">Performance Recognition</h4>
                                            <p class="text-sm opacity-90">Prof. Michael Zhang achieved 127% of quarterly research goals. Recommend for departmental recognition and consider for leadership development program.</p>
                                            <button class="mt-2 bg-white bg-opacity-20 hover:bg-opacity-30 px-3 py-1 rounded text-sm font-medium transition-all" onclick="recognizeAchievement('michael_zhang')">
                                                Send Recognition
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Performance Trends Chart -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Team Performance Trends</h3>
                            <div style="height: 400px;">
                                <canvas id="performanceChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions & Status -->
                    <div>
                        <!-- Quick Actions -->
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
                            <div class="space-y-3">
                                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg font-medium transition-colors text-left" onclick="showModal('addStaffModal')">
                                    <i class="fas fa-user-plus mr-3"></i>Add New Staff Member
                                </button>
                                <button class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg font-medium transition-colors text-left" onclick="scheduleTeamMeeting()">
                                    <i class="fas fa-calendar-plus mr-3"></i>Schedule Team Meeting
                                </button>
                                <button class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-3 rounded-lg font-medium transition-colors text-left" onclick="generateReport()">
                                    <i class="fas fa-file-alt mr-3"></i>Generate Performance Report
                                </button>
                                <button class="w-full bg-orange-600 hover:bg-orange-700 text-white px-4 py-3 rounded-lg font-medium transition-colors text-left" onclick="balanceWorkload()">
                                    <i class="fas fa-balance-scale mr-3"></i>Auto-Balance Workload
                                </button>
                            </div>
                        </div>

                        <!-- Team Status Overview -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Team Status</h3>
                            <div class="space-y-4" id="teamStatus">
                                <div class="flex items-center justify-between p-3 bg-white rounded">
                                    <div class="flex items-center">
                                        <span class="performance-indicator indicator-excellent"></span>
                                        <span class="text-sm font-medium">Excellent Performance</span>
                                    </div>
                                    <span class="text-sm text-gray-600">6 staff</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-white rounded">
                                    <div class="flex items-center">
                                        <span class="performance-indicator indicator-good"></span>
                                        <span class="text-sm font-medium">Good Performance</span>
                                    </div>
                                    <span class="text-sm text-gray-600">9 staff</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-white rounded">
                                    <div class="flex items-center">
                                        <span class="performance-indicator indicator-average"></span>
                                        <span class="text-sm font-medium">Average Performance</span>
                                    </div>
                                    <span class="text-sm text-gray-600">2 staff</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-white rounded">
                                    <div class="flex items-center">
                                        <span class="performance-indicator indicator-needs-improvement"></span>
                                        <span class="text-sm font-medium">Needs Support</span>
                                    </div>
                                    <span class="text-sm text-gray-600">1 staff</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Management Tab -->
            <div id="team" class="tab-content p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">Team Members Management</h3>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium" onclick="showModal('addStaffModal')">
                        <i class="fas fa-plus mr-2"></i>Add Staff Member
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="teamMembers">
                    <!-- Team members will be populated here -->
                </div>
            </div>

            <!-- Workload Balancing Tab -->
            <div id="workload" class="tab-content p-6">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">AI-Powered Workload Distribution</h3>
                    
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <div style="height: 400px;">
                            <canvas id="workloadChart"></canvas>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Workload Analysis -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h4 class="font-semibold text-gray-800 mb-4">Workload Analysis</h4>
                            <div class="space-y-4" id="workloadAnalysis">
                                <!-- Populated by JavaScript -->
                            </div>
                        </div>

                        <!-- AI Recommendations -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h4 class="font-semibold text-gray-800 mb-4">AI Balancing Recommendations</h4>
                            <div class="space-y-4" id="balancingRecommendations">
                                <!-- Populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Analytics Tab -->
            <div id="analytics" class="tab-content p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                    <!-- Productivity Chart -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Productivity Metrics</h3>
                        <div style="height: 300px;">
                            <canvas id="productivityChart"></canvas>
                        </div>
                    </div>

                    <!-- Performance Comparison -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Department Comparison</h3>
                        <div style="height: 300px;">
                            <canvas id="comparisonChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Individual Performance Table -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Individual Performance Metrics</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white rounded-lg overflow-hidden">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Staff Member</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Performance Score</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Projects Completed</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Efficiency Rating</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Goal Achievement</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="performanceTable" class="divide-y divide-gray-200">
                                <!-- Populated by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Staff Scheduling Tab -->
            <div id="scheduling" class="tab-content p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">Staff Scheduling & Calendar Management</h3>
                    <div class="flex space-x-2">
                        <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium" onclick="showModal('scheduleEventModal')">
                            <i class="fas fa-plus mr-2"></i>Add Event
                        </button>
                        <button class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium" onclick="optimizeSchedule()">
                            <i class="fas fa-magic mr-2"></i>AI Optimize
                        </button>
                    </div>
                </div>

                <!-- Schedule Grid -->
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h4 class="font-semibold text-gray-800 mb-4">Weekly Schedule Overview</h4>
                    <div class="schedule-grid" id="scheduleGrid">
                        <!-- Populated by JavaScript -->
                    </div>
                </div>

                <!-- Schedule Statistics -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="font-semibold text-gray-800 mb-4">Schedule Efficiency</h4>
                        <div style="height: 200px;">
                            <canvas id="scheduleEfficiencyChart"></canvas>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="font-semibold text-gray-800 mb-4">Meeting Distribution</h4>
                        <div style="height: 200px;">
                            <canvas id="meetingDistributionChart"></canvas>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="font-semibold text-gray-800 mb-4">Availability Overview</h4>
                        <div class="space-y-3" id="availabilityOverview">
                            <!-- Populated by JavaScript -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resource Management Tab -->
            <div id="resources" class="tab-content p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Resource Allocation -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Resource Allocation</h3>
                        <div style="height: 300px;">
                            <canvas id="resourceChart"></canvas>
                        </div>
                    </div>

                    <!-- Budget Tracking -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Budget Utilization</h3>
                        <div style="height: 300px;">
                            <canvas id="budgetChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Resource Management Table -->
                <div class="bg-gray-50 rounded-lg p-6 mt-6">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="font-semibold text-gray-800">Resource Inventory</h4>
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium" onclick="showModal('addResourceModal')">
                            <i class="fas fa-plus mr-2"></i>Add Resource
                        </button>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white rounded-lg overflow-hidden">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Resource Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assigned To</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilization</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="resourceTable" class="divide-y divide-gray-200">
                                <!-- Populated by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Staff Modal -->
    <div id="addStaffModal" class="modal">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Add New Staff Member</h3>
                <button onclick="hideModal('addStaffModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="addStaffForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input type="text" id="staffName" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Position</label>
                    <select id="staffPosition" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Select position...</option>
                        <option value="Professor">Professor</option>
                        <option value="Associate Professor">Associate Professor</option>
                        <option value="Assistant Professor">Assistant Professor</option>
                        <option value="Senior Researcher">Senior Researcher</option>
                        <option value="Research Fellow">Research Fellow</option>
                        <option value="Lecturer">Lecturer</option>
                        <option value="Administrative Staff">Administrative Staff</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                    <select id="staffDepartment" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Select department...</option>
                        <option value="Computer Science">Computer Science</option>
                        <option value="Engineering">Engineering</option>
                        <option value="Mathematics">Mathematics</option>
                        <option value="Psychology">Psychology</option>
                        <option value="Business">Business</option>
                        <option value="Design">Design</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" id="staffEmail" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Initial Workload (%)</label>
                    <input type="number" id="staffWorkload" min="0" max="100" value="50" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="hideModal('addStaffModal')" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Add Staff Member
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Schedule Event Modal -->
    <div id="scheduleEventModal" class="modal">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Schedule Event</h3>
                <button onclick="hideModal('scheduleEventModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="scheduleEventForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Event Title</label>
                    <input type="text" id="eventTitle" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date & Time</label>
                    <input type="datetime-local" id="eventDateTime" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Duration (minutes)</label>
                    <select id="eventDuration" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="30">30 minutes</option>
                        <option value="45">45 minutes</option>
                        <option value="60" selected>1 hour</option>
                        <option value="90">1.5 hours</option>
                        <option value="120">2 hours</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Event Type</label>
                    <select id="eventType" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="meeting">Meeting</option>
                        <option value="presentation">Presentation</option>
                        <option value="workshop">Workshop</option>
                        <option value="conference">Conference</option>
                        <option value="review">Review Session</option>
                    </select>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="hideModal('scheduleEventModal')" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Schedule Event
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Resource Modal -->
    <div id="addResourceModal" class="modal">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Add New Resource</h3>
                <button onclick="hideModal('addResourceModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="addResourceForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Resource Name</label>
                    <input type="text" id="resourceName" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Resource Type</label>
                    <select id="resourceType" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Select type...</option>
                        <option value="Equipment">Equipment</option>
                        <option value="Software">Software</option>
                        <option value="Budget">Budget</option>
                        <option value="Facility">Facility</option>
                        <option value="Vehicle">Vehicle</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Initial Budget ($)</label>
                    <input type="number" id="resourceBudget" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="hideModal('addResourceModal')" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Add Resource
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Notification -->
    <div id="notification" class="notification"></div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Dr. Ahmed Al-Sa'di</h3>
                    <p class="text-gray-300 mb-4">
                        This Smart Academic Team Management System was developed to support academic departments in optimizing their human resources, improving collaboration, and achieving institutional excellence through data-driven insights.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">System Features</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li>• AI-Powered Workload Balancing</li>
                        <li>• Performance Analytics</li>
                        <li>• Resource Management</li>
                        <li>• Staff Scheduling</li>
                        <li>• Real-time Collaboration</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Research Areas</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li>• Human-Computer Interaction</li>
                        <li>• Educational Technology</li>
                        <li>• Team Management Systems</li>
                        <li>• AI in Academic Administration</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact Information</h4>
                    <div class="space-y-2 text-gray-300">
                        <p><i class="fas fa-envelope mr-2"></i>goalsadi@gmail.com</p>
                        <p><i class="fas fa-phone mr-2"></i>0407687781 (AUS)</p>
                        <p><i class="fas fa-phone mr-2"></i>0211286240 (NZ)</p>
                        <div class="flex space-x-4 mt-4">
                            <a href="#" class="hover:text-blue-400"><i class="fab fa-linkedin text-xl"></i></a>
                            <a href="#" class="hover:text-blue-400"><i class="fas fa-graduation-cap text-xl"></i></a>
                            <a href="#" class="hover:text-blue-400"><i class="fab fa-researchgate text-xl"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>© 2025 Dr. Ahmed Al-Sa'di. All rights reserved. | Smart Academic Team Management System v2.0</p>
                <p class="mt-2">Built with AI-powered analytics for academic excellence and team optimization.</p>
            </div>
        </div>
    </footer>

    <script>
        // Global variables
        let teamData = [];
        let charts = {};
        let currentUser = { name: 'Dr. Ahmed', avatar: 'DA' };

        // Sample data initialization
        function initializeData() {
            teamData = [
                {
                    id: 1,
                    name: 'Dr. Sarah Chen',
                    position: 'Senior Researcher',
                    department: 'Computer Science',
                    email: 's.chen@university.edu',
                    workload: 95,
                    performanceScore: 92,
                    projectsCompleted: 8,
                    efficiency: 88,
                    goalAchievement: 105,
                    avatar: 'SC',
                    status: 'excellent'
                },
                {
                    id: 2,
                    name: 'Prof. Michael Zhang',
                    position: 'Professor',
                    department: 'Engineering',
                    email: 'm.zhang@university.edu',
                    workload: 85,
                    performanceScore: 96,
                    projectsCompleted: 12,
                    efficiency: 94,
                    goalAchievement: 127,
                    avatar: 'MZ',
                    status: 'excellent'
                },
                {
                    id: 3,
                    name: 'Dr. Lisa Rodriguez',
                    position: 'Assistant Professor',
                    department: 'Design',
                    email: 'l.rodriguez@university.edu',
                    workload: 75,
                    performanceScore: 87,
                    projectsCompleted: 6,
                    efficiency: 82,
                    goalAchievement: 98,
                    avatar: 'LR',
                    status: 'good'
                },
                {
                    id: 4,
                    name: 'Dr. Emma Wilson',
                    position: 'Research Fellow',
                    department: 'Psychology',
                    email: 'e.wilson@university.edu',
                    workload: 65,
                    performanceScore: 89,
                    projectsCompleted: 7,
                    efficiency: 91,
                    goalAchievement: 103,
                    avatar: 'EW',
                    status: 'good'
                },
                {
                    id: 5,
                    name: 'Prof. David Kim',
                    position: 'Associate Professor',
                    department: 'Business',
                    email: 'd.kim@university.edu',
                    workload: 80,
                    performanceScore: 84,
                    projectsCompleted: 5,
                    efficiency: 79,
                    goalAchievement: 89,
                    avatar: 'DK',
                    status: 'good'
                },
                {
                    id: 6,
                    name: 'Dr. Rachel Adams',
                    position: 'Lecturer',
                    department: 'Mathematics',
                    email: 'r.adams@university.edu',
                    workload: 70,
                    performanceScore: 78,
                    projectsCompleted: 4,
                    efficiency: 75,
                    goalAchievement: 82,
                    avatar: 'RA',
                    status: 'average'
                }
            ];

            // Store data in localStorage for persistence
            localStorage.setItem('teamData', JSON.stringify(teamData));
        }

        // Load data from localStorage or initialize
        function loadData() {
            const stored = localStorage.getItem('teamData');
            if (stored) {
                teamData = JSON.parse(stored);
            } else {
                initializeData();
            }
        }

        // Save data to localStorage
        function saveData() {
            localStorage.setItem('teamData', JSON.stringify(teamData));
        }

        // Tab switching functionality
        function initTabs() {
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const tabId = btn.getAttribute('data-tab');
                    
                    // Update active tab button
                    document.querySelectorAll('.tab-btn').forEach(b => {
                        b.classList.remove('active');
                    });
                    btn.classList.add('active');
                    
                    // Show corresponding tab content
                    document.querySelectorAll('.tab-content').forEach(content => {
                        content.classList.remove('active');
                    });
                    document.getElementById(tabId).classList.add('active');
                    
                    // Initialize tab-specific functionality
                    switch(tabId) {
                        case 'team':
                            renderTeamMembers();
                            break;
                        case 'workload':
                            initWorkloadChart();
                            renderWorkloadAnalysis();
                            break;
                        case 'analytics':
                            initAnalyticsCharts();
                            renderPerformanceTable();
                            break;
                        case 'scheduling':
                            renderScheduleGrid();
                            initSchedulingCharts();
                            break;
                        case 'resources':
                            initResourceCharts();
                            renderResourceTable();
                            break;
                    }
                });
            });
        }

        // Initialize charts
        function initPerformanceChart() {
            const ctx = document.getElementById('performanceChart').getContext('2d');
            charts.performance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: 'Team Performance',
                        data: [72, 75, 78, 82, 85, 88, 86, 89, 91, 87, 92, 89],
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79, 70, 229, 0.1)',
                        tension: 0.4,
                        fill: true
                    }, {
                        label: 'Department Average',
                        data: [68, 70, 72, 74, 76, 78, 77, 79, 81, 80, 82, 81],
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            min: 60,
                            max: 100
                        }
                    }
                }
            });
        }

        function initWorkloadChart() {
            const ctx = document.getElementById('workloadChart').getContext('2d');
            if (charts.workload) {
                charts.workload.destroy();
            }
            
            charts.workload = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: teamData.map(member => member.name.split(' ').pop()),
                    datasets: [{
                        label: 'Current Workload (%)',
                        data: teamData.map(member => member.workload),
                        backgroundColor: teamData.map(member => {
                            if (member.workload >= 90) return 'rgba(239, 68, 68, 0.7)';
                            if (member.workload >= 75) return 'rgba(245, 158, 11, 0.7)';
                            return 'rgba(16, 185, 129, 0.7)';
                        }),
                        borderColor: teamData.map(member => {
                            if (member.workload >= 90) return '#ef4444';
                            if (member.workload >= 75) return '#f59e0b';
                            return '#10b981';
                        }),
                        borderWidth: 2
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
                            max: 100,
                            ticks: {
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }
                    }
                }
            });
        }

        function initAnalyticsCharts() {
            // Productivity Chart
            const productivityCtx = document.getElementById('productivityChart').getContext('2d');
            if (charts.productivity) {
                charts.productivity.destroy();
            }
            
            charts.productivity = new Chart(productivityCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Research', 'Teaching', 'Administrative', 'Supervision', 'Service'],
                    datasets: [{
                        data: [35, 25, 15, 15, 10],
                        backgroundColor: [
                            '#4f46e5',
                            '#10b981',
                            '#f59e0b',
                            '#ef4444',
                            '#8b5cf6'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Comparison Chart
            const comparisonCtx = document.getElementById('comparisonChart').getContext('2d');
            if (charts.comparison) {
                charts.comparison.destroy();
            }
            
            charts.comparison = new Chart(comparisonCtx, {
                type: 'radar',
                data: {
                    labels: ['Performance', 'Efficiency', 'Innovation', 'Collaboration', 'Leadership'],
                    datasets: [{
                        label: 'Our Department',
                        data: [89, 85, 92, 88, 86],
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79, 70, 229, 0.2)',
                    }, {
                        label: 'University Average',
                        data: [75, 78, 73, 80, 77],
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.2)',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });
        }

        function initSchedulingCharts() {
            // Schedule Efficiency Chart
            const efficiencyCtx = document.getElementById('scheduleEfficiencyChart').getContext('2d');
            if (charts.scheduleEfficiency) {
                charts.scheduleEfficiency.destroy();
            }
            
            charts.scheduleEfficiency = new Chart(efficiencyCtx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
                    datasets: [{
                        label: 'Schedule Efficiency (%)',
                        data: [85, 92, 78, 89, 94],
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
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
                            beginAtZero: false,
                            min: 70,
                            max: 100
                        }
                    }
                }
            });

            // Meeting Distribution Chart
            const meetingCtx = document.getElementById('meetingDistributionChart').getContext('2d');
            if (charts.meetingDistribution) {
                charts.meetingDistribution.destroy();
            }
            
            charts.meetingDistribution = new Chart(meetingCtx, {
                type: 'pie',
                data: {
                    labels: ['Team Meetings', 'One-on-Ones', 'Project Reviews', 'Training'],
                    datasets: [{
                        data: [40, 25, 20, 15],
                        backgroundColor: [
                            '#4f46e5',
                            '#10b981',
                            '#f59e0b',
                            '#ef4444'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        function initResourceCharts() {
            // Resource Allocation Chart
            const resourceCtx = document.getElementById('resourceChart').getContext('2d');
            if (charts.resource) {
                charts.resource.destroy();
            }
            
            charts.resource = new Chart(resourceCtx, {
                type: 'bar',
                data: {
                    labels: ['Equipment', 'Software', 'Facilities', 'Travel', 'Training'],
                    datasets: [{
                        label: 'Allocated Budget ($)',
                        data: [45000, 28000, 35000, 15000, 12000],
                        backgroundColor: [
                            '#4f46e5',
                            '#10b981',
                            '#f59e0b',
                            '#ef4444',
                            '#8b5cf6'
                        ]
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
                            ticks: {
                                callback: function(value) {
                                    return '$' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });

            // Budget Chart
            const budgetCtx = document.getElementById('budgetChart').getContext('2d');
            if (charts.budget) {
                charts.budget.destroy();
            }
            
            charts.budget = new Chart(budgetCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Utilized', 'Available', 'Reserved'],
                    datasets: [{
                        data: [68, 22, 10],
                        backgroundColor: [
                            '#10b981',
                            '#e5e7eb',
                            '#f59e0b'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Render team members
        function renderTeamMembers() {
            const container = document.getElementById('teamMembers');
            container.innerHTML = '';
            
            teamData.forEach((member, index) => {
                const workloadClass = member.workload >= 90 ? 'workload-high' : 
                                    member.workload >= 75 ? 'workload-medium' : 'workload-low';
                
                const statusColor = member.status === 'excellent' ? 'green' : 
                                  member.status === 'good' ? 'blue' : 
                                  member.status === 'average' ? 'yellow' : 'red';

                const memberCard = `
                    <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                        <div class="flex items-center mb-4">
                            <div class="avatar avatar-${(index % 6) + 1} mr-4">${member.avatar}</div>
                            <div>
                                <h4 class="font-semibold text-gray-800">${member.name}</h4>
                                <p class="text-sm text-gray-600">${member.position}</p>
                                <p class="text-xs text-gray-500">${member.department}</p>
                            </div>
                        </div>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Workload</span>
                                <span class="font-medium text-${statusColor}-600">${member.workload}%</span>
                            </div>
                            <div class="workload-bar">
                                <div class="workload-fill ${workloadClass}" style="width: ${member.workload}%"></div>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Performance</span>
                                <span class="font-medium">${member.performanceScore}/100</span>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Projects</span>
                                <span class="font-medium">${member.projectsCompleted}</span>
                            </div>
                            
                            <div class="pt-3 border-t">
                                <div class="flex space-x-2">
                                    <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-sm font-medium transition-colors" onclick="editStaffMember(${member.id})">
                                        Edit
                                    </button>
                                    <button class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-3 py-2 rounded text-sm" onclick="contactMember('${member.email}')">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                    <button class="bg-red-100 hover:bg-red-200 text-red-600 px-3 py-2 rounded text-sm" onclick="removeStaffMember(${member.id})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                container.innerHTML += memberCard;
            });
        }

        // Render workload analysis
        function renderWorkloadAnalysis() {
            const container = document.getElementById('workloadAnalysis');
            container.innerHTML = '';
            
            teamData.forEach(member => {
                const statusColor = member.workload >= 90 ? 'red' : 
                                  member.workload >= 75 ? 'yellow' : 'green';
                const statusText = member.workload >= 90 ? 'Overloaded' : 
                                 member.workload >= 75 ? 'High Load' : 'Optimal';
                
                const analysisItem = `
                    <div class="bg-white p-4 rounded border-l-4 border-${statusColor}-500">
                        <div class="flex justify-between items-center mb-2">
                            <h5 class="font-medium text-gray-800">${member.name}</h5>
                            <span class="bg-${statusColor}-100 text-${statusColor}-800 text-xs px-2 py-1 rounded">${statusText}</span>
                        </div>
                        <div class="workload-bar mb-2">
                            <div class="workload-fill workload-${member.workload >= 90 ? 'high' : member.workload >= 75 ? 'medium' : 'low'}" style="width: ${member.workload}%"></div>
                        </div>
                        <p class="text-sm text-gray-600">${member.workload}% capacity • ${member.projectsCompleted} active projects</p>
                    </div>
                `;
                container.innerHTML += analysisItem;
            });
        }

        // Render performance table
        function renderPerformanceTable() {
            const tbody = document.getElementById('performanceTable');
            tbody.innerHTML = '';
            
            teamData.forEach((member, index) => {
                const row = `
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="avatar avatar-${(index % 6) + 1} mr-3">${member.avatar}</div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">${member.name}</div>
                                    <div class="text-sm text-gray-500">${member.position}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">${member.performanceScore}/100</div>
                            <div class="w-16 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: ${member.performanceScore}%"></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${member.projectsCompleted}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${member.efficiency}%</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${member.goalAchievement}%</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button class="text-indigo-600 hover:text-indigo-900 mr-3" onclick="viewDetails(${member.id})">View</button>
                            <button class="text-green-600 hover:text-green-900" onclick="generateIndividualReport(${member.id})">Report</button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        // Render schedule grid
        function renderScheduleGrid() {
            const container = document.getElementById('scheduleGrid');
            container.innerHTML = '';
            
            const days = ['Time', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            const timeSlots = ['9:00 AM', '10:00 AM', '11:00 AM', '12:00 PM', '1:00 PM', '2:00 PM', '3:00 PM', '4:00 PM'];
            
            // Headers
            days.forEach(day => {
                const header = document.createElement('div');
                header.className = 'schedule-cell schedule-header';
                header.textContent = day;
                container.appendChild(header);
            });
            
            // Time slots and events
            timeSlots.forEach(time => {
                // Time column
                const timeCell = document.createElement('div');
                timeCell.className = 'schedule-cell schedule-header';
                timeCell.textContent = time;
                container.appendChild(timeCell);
                
                // Day columns
                for (let day = 1; day <= 7; day++) {
                    const cell = document.createElement('div');
                    cell.className = 'schedule-cell';
                    
                    // Add sample events
                    if (Math.random() > 0.7) {
                        const event = document.createElement('div');
                        event.className = 'schedule-event';
                        event.textContent = ['Team Meeting', 'Research Review', 'Project Discussion', 'Training'][Math.floor(Math.random() * 4)];
                        cell.appendChild(event);
                    }
                    
                    container.appendChild(cell);
                }
            });
        }

        // Render resource table
        function renderResourceTable() {
            const tbody = document.getElementById('resourceTable');
            const resources = [
                { name: 'High-Performance Computing Lab', type: 'Equipment', assignedTo: 'Dr. Sarah Chen', utilization: 85, status: 'Active' },
                { name: 'MATLAB License Pack', type: 'Software', assignedTo: 'Prof. Michael Zhang', utilization: 92, status: 'Active' },
                { name: 'Conference Room A', type: 'Facility', assignedTo: 'Available', utilization: 67, status: 'Available' },
                { name: 'Research Vehicle', type: 'Vehicle', assignedTo: 'Dr. Emma Wilson', utilization: 45, status: 'Active' },
                { name: 'Training Budget 2024', type: 'Budget', assignedTo: 'Department', utilization: 73, status: 'Active' }
            ];
            
            tbody.innerHTML = '';
            resources.forEach(resource => {
                const utilizationColor = resource.utilization >= 80 ? 'red' : 
                                       resource.utilization >= 60 ? 'yellow' : 'green';
                
                const row = `
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${resource.name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${resource.type}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${resource.assignedTo}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">${resource.utilization}%</div>
                            <div class="w-16 bg-gray-200 rounded-full h-2">
                                <div class="bg-${utilizationColor}-600 h-2 rounded-full" style="width: ${resource.utilization}%"></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${resource.status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}">${resource.status}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                            <button class="text-red-600 hover:text-red-900">Remove</button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        // Modal functions
        function showModal(modalId) {
            document.getElementById(modalId).classList.add('show');
        }

        function hideModal(modalId) {
            document.getElementById(modalId).classList.remove('show');
        }

        // Notification function
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            notification.textContent = message;
            notification.className = `notification ${type}`;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 4000);
        }

        // Action functions
        function applyRecommendation(type) {
            switch(type) {
                case 'workload':
                    showNotification('Workload redistribution applied successfully!', 'success');
                    // Update workload for demonstration
                    teamData[0].workload = 82; // Dr. Sarah Chen
                    teamData[3].workload = 73; // Dr. Emma Wilson
                    saveData();
                    break;
                case 'meetings':
                    showNotification('Meeting schedule optimized with 45-minute slots!', 'info');
                    break;
            }
        }

        function recognizeAchievement(staffId) {
            showNotification('Recognition sent to Prof. Michael Zhang!', 'success');
        }

        function scheduleTeamMeeting() {
            showModal('scheduleEventModal');
        }

        function generateReport() {
            showNotification('Generating comprehensive performance report...', 'info');
            setTimeout(() => {
                showNotification('Performance report generated successfully!', 'success');
            }, 2000);
        }

        function balanceWorkload() {
            showNotification('AI is analyzing workload distribution...', 'info');
            setTimeout(() => {
                // Simulate workload balancing
                teamData.forEach(member => {
                    if (member.workload > 85) {
                        member.workload = Math.max(70, member.workload - 10);
                    } else if (member.workload < 65) {
                        member.workload = Math.min(80, member.workload + 5);
                    }
                });
                saveData();
                showNotification('Workload automatically balanced!', 'success');
                if (document.getElementById('workload').classList.contains('active')) {
                    initWorkloadChart();
                    renderWorkloadAnalysis();
                }
            }, 3000);
        }

        function editStaffMember(id) {
            showNotification('Edit functionality coming soon!', 'info');
        }

        function removeStaffMember(id) {
            if (confirm('Are you sure you want to remove this staff member?')) {
                teamData = teamData.filter(member => member.id !== id);
                saveData();
                renderTeamMembers();
                showNotification('Staff member removed successfully!', 'success');
            }
        }

        function contactMember(email) {
            window.location.href = `mailto:${email}`;
        }

        function optimizeSchedule() {
            showNotification('AI is optimizing the schedule...', 'info');
            setTimeout(() => {
                renderScheduleGrid();
                showNotification('Schedule optimized for maximum efficiency!', 'success');
            }, 2000);
        }

        // Form handlers
        document.addEventListener('DOMContentLoaded', function() {
            loadData();
            initTabs();
            initPerformanceChart();
            renderTeamMembers();
            
            // Add Staff Form
            document.getElementById('addStaffForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const newStaff = {
                    id: teamData.length + 1,
                    name: document.getElementById('staffName').value,
                    position: document.getElementById('staffPosition').value,
                    department: document.getElementById('staffDepartment').value,
                    email: document.getElementById('staffEmail').value,
                    workload: parseInt(document.getElementById('staffWorkload').value),
                    performanceScore: 80,
                    projectsCompleted: 0,
                    efficiency: 75,
                    goalAchievement: 100,
                    avatar: document.getElementById('staffName').value.split(' ').map(n => n[0]).join('').toUpperCase(),
                    status: 'good'
                };
                
                teamData.push(newStaff);
                saveData();
                hideModal('addStaffModal');
                renderTeamMembers();
                showNotification('New staff member added successfully!', 'success');
                
                // Update dashboard stats
                document.getElementById('totalStaff').textContent = teamData.length;
                
                this.reset();
            });
            
            // Schedule Event Form
            document.getElementById('scheduleEventForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const eventData = {
                    title: document.getElementById('eventTitle').value,
                    dateTime: document.getElementById('eventDateTime').value,
                    duration: document.getElementById('eventDuration').value,
                    type: document.getElementById('eventType').value
                };
                
                hideModal('scheduleEventModal');
                showNotification('Event scheduled successfully!', 'success');
                this.reset();
            });
            
            // Add Resource Form
            document.getElementById('addResourceForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                hideModal('addResourceModal');
                showNotification('Resource added successfully!', 'success');
                renderResourceTable();
                this.reset();
            });
            
            // Update dashboard stats
            document.getElementById('totalStaff').textContent = teamData.length;
            document.getElementById('avgWorkload').textContent = Math.round(teamData.reduce((sum, member) => sum + member.workload, 0) / teamData.length) + '%';
        });
    </script>
</body>
</html>
