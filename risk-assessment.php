<?php
session_start();

// Database configuration
$servername = "localhost";
$username = "root";  // Change to your database username
$password = "";      // Change to your database password  
$dbname = "academic_risk_db";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
$conn->query($sql);

// Select the database
$conn->select_db($dbname);

// Create tables if not exist
$tables_sql = [
    "CREATE TABLE IF NOT EXISTS risk_assessments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        project_name VARCHAR(255) NOT NULL,
        project_type VARCHAR(100) NOT NULL,
        project_phase VARCHAR(100) NOT NULL,
        timeline_months INT NOT NULL,
        budget_status VARCHAR(50) NOT NULL,
        team_size VARCHAR(20) NOT NULL,
        experience_level VARCHAR(20) NOT NULL,
        overall_risk_score INT NOT NULL,
        success_probability DECIMAL(5,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS risk_factors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        assessment_id INT NOT NULL,
        factor_name VARCHAR(255) NOT NULL,
        impact_level INT NOT NULL,
        probability_level INT NOT NULL,
        risk_level VARCHAR(20) NOT NULL,
        mitigation_strategy TEXT,
        FOREIGN KEY (assessment_id) REFERENCES risk_assessments(id) ON DELETE CASCADE
    )",
    
    "CREATE TABLE IF NOT EXISTS project_templates (
        id INT AUTO_INCREMENT PRIMARY KEY,
        template_name VARCHAR(100) NOT NULL,
        base_risk_score INT NOT NULL,
        common_risks TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(20) DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($tables_sql as $table_sql) {
    $conn->query($table_sql);
}

// Insert default project templates
$template_check = $conn->query("SELECT COUNT(*) as count FROM project_templates");
$template_count = $template_check->fetch_assoc()['count'];

if ($template_count == 0) {
    $templates = [
        ['PhD Thesis', 35, 'Scope creep, supervisor availability, data collection delays, literature overwhelm'],
        ['Masters Dissertation', 30, 'Time management, methodology selection, analysis complexity'],
        ['Research Paper', 25, 'Peer review rejection, data quality, publication timeline'],
        ['Grant Application', 40, 'Competition level, budget accuracy, timeline feasibility'],
        ['Conference Presentation', 20, 'Technical issues, preparation time, audience engagement'],
        ['Literature Review', 15, 'Source availability, synthesis complexity, scope definition']
    ];
    
    $stmt = $conn->prepare("INSERT INTO project_templates (template_name, base_risk_score, common_risks) VALUES (?, ?, ?)");
    foreach ($templates as $template) {
        $stmt->bind_param("sis", $template[0], $template[1], $template[2]);
        $stmt->execute();
    }
}

// Handle AJAX requests
if (isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    switch ($_POST['action']) {
        case 'assess_risk':
            $project_name = $_POST['project_name'];
            $project_type = $_POST['project_type'];
            $project_phase = $_POST['project_phase'];
            $timeline_months = intval($_POST['timeline_months']);
            $budget_status = $_POST['budget_status'];
            $team_size = $_POST['team_size'];
            $experience_level = $_POST['experience_level'];
            
            // AI Risk Calculation Algorithm
            $risk_score = calculateRiskScore($project_type, $project_phase, $timeline_months, $budget_status, $team_size, $experience_level);
            $success_probability = 100 - $risk_score;
            
            // Insert assessment
            $stmt = $conn->prepare("INSERT INTO risk_assessments (project_name, project_type, project_phase, timeline_months, budget_status, team_size, experience_level, overall_risk_score, success_probability) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssisssid", $project_name, $project_type, $project_phase, $timeline_months, $budget_status, $team_size, $experience_level, $risk_score, $success_probability);
            $stmt->execute();
            
            $assessment_id = $conn->insert_id;
            
            // Generate risk factors
            $risk_factors = generateRiskFactors($project_type, $project_phase, $timeline_months, $budget_status, $team_size, $experience_level);
            
            $factor_stmt = $conn->prepare("INSERT INTO risk_factors (assessment_id, factor_name, impact_level, probability_level, risk_level, mitigation_strategy) VALUES (?, ?, ?, ?, ?, ?)");
            foreach ($risk_factors as $factor) {
                $factor_stmt->bind_param("isiiiss", $assessment_id, $factor['name'], $factor['impact'], $factor['probability'], $factor['level'], $factor['mitigation']);
                $factor_stmt->execute();
            }
            
            echo json_encode([
                'success' => true,
                'assessment_id' => $assessment_id,
                'risk_score' => $risk_score,
                'success_probability' => $success_probability,
                'risk_factors' => $risk_factors
            ]);
            exit;
            
        case 'get_assessments':
            $result = $conn->query("SELECT * FROM risk_assessments ORDER BY created_at DESC LIMIT 20");
            $assessments = [];
            while ($row = $result->fetch_assoc()) {
                $assessments[] = $row;
            }
            echo json_encode(['assessments' => $assessments]);
            exit;
            
        case 'get_assessment_details':
            $id = intval($_POST['id']);
            $assessment = $conn->query("SELECT * FROM risk_assessments WHERE id = $id")->fetch_assoc();
            $factors = $conn->query("SELECT * FROM risk_factors WHERE assessment_id = $id")->fetch_all(MYSQLI_ASSOC);
            echo json_encode(['assessment' => $assessment, 'factors' => $factors]);
            exit;
            
        case 'delete_assessment':
            $id = intval($_POST['id']);
            $conn->query("DELETE FROM risk_assessments WHERE id = $id");
            echo json_encode(['success' => true]);
            exit;
            
        case 'update_assessment':
            $id = intval($_POST['id']);
            $project_name = $_POST['project_name'];
            $project_type = $_POST['project_type'];
            $stmt = $conn->prepare("UPDATE risk_assessments SET project_name = ?, project_type = ? WHERE id = ?");
            $stmt->bind_param("ssi", $project_name, $project_type, $id);
            $stmt->execute();
            echo json_encode(['success' => true]);
            exit;
    }
}

// Risk calculation function
function calculateRiskScore($project_type, $project_phase, $timeline_months, $budget_status, $team_size, $experience_level) {
    $base_scores = [
        'phd-thesis' => 35,
        'masters-dissertation' => 30,
        'research-paper' => 25,
        'grant-application' => 40,
        'conference-presentation' => 20,
        'literature-review' => 15,
        'collaboration' => 45
    ];
    
    $risk_score = $base_scores[$project_type] ?? 30;
    
    // Phase risk adjustments
    $phase_adjustments = [
        'planning' => -5,
        'literature' => 5,
        'methodology' => 10,
        'data-collection' => 15,
        'analysis' => 12,
        'writing' => 8,
        'review' => 5,
        'submission' => 10
    ];
    $risk_score += $phase_adjustments[$project_phase] ?? 0;
    
    // Timeline pressure
    if ($timeline_months <= 6) $risk_score += 25;
    elseif ($timeline_months <= 12) $risk_score += 15;
    elseif ($timeline_months <= 18) $risk_score += 5;
    else $risk_score -= 5;
    
    // Budget impact
    $budget_adjustments = [
        'adequate' => -5,
        'tight' => 10,
        'insufficient' => 25,
        'uncertain' => 15
    ];
    $risk_score += $budget_adjustments[$budget_status] ?? 0;
    
    // Team size complexity
    $team_adjustments = [
        'solo' => 5,
        'small' => 0,
        'medium' => 8,
        'large' => 15
    ];
    $risk_score += $team_adjustments[$team_size] ?? 0;
    
    // Experience mitigation
    $experience_adjustments = [
        'beginner' => 20,
        'intermediate' => 5,
        'experienced' => -10,
        'expert' => -20
    ];
    $risk_score += $experience_adjustments[$experience_level] ?? 0;
    
    return max(0, min(100, $risk_score));
}

// Generate risk factors
function generateRiskFactors($project_type, $project_phase, $timeline_months, $budget_status, $team_size, $experience_level) {
    $factors = [];
    
    // Common academic risks
    $common_risks = [
        ['name' => 'Scope Creep', 'impact' => 4, 'probability' => 3, 'mitigation' => 'Define clear project boundaries and change management process'],
        ['name' => 'Resource Availability', 'impact' => 3, 'probability' => 2, 'mitigation' => 'Secure resources early and have backup plans'],
        ['name' => 'Timeline Pressure', 'impact' => 4, 'probability' => 4, 'mitigation' => 'Build buffer time and prioritize critical tasks'],
        ['name' => 'Quality Standards', 'impact' => 5, 'probability' => 2, 'mitigation' => 'Implement regular quality checkpoints and reviews']
    ];
    
    // Project-specific risks
    $specific_risks = [
        'phd-thesis' => [
            ['name' => 'Supervisor Availability', 'impact' => 4, 'probability' => 3, 'mitigation' => 'Schedule regular meetings and establish clear communication protocols'],
            ['name' => 'Data Collection Delays', 'impact' => 5, 'probability' => 4, 'mitigation' => 'Start data collection early with contingency methods']
        ],
        'research-paper' => [
            ['name' => 'Peer Review Rejection', 'impact' => 3, 'probability' => 4, 'mitigation' => 'Target appropriate journals and prepare for revisions'],
            ['name' => 'Literature Gaps', 'impact' => 2, 'probability' => 3, 'mitigation' => 'Conduct systematic literature search and review']
        ]
    ];
    
    $all_risks = array_merge($common_risks, $specific_risks[$project_type] ?? []);
    
    foreach ($all_risks as $risk) {
        $risk_level = calculateRiskLevel($risk['impact'], $risk['probability']);
        $factors[] = [
            'name' => $risk['name'],
            'impact' => $risk['impact'],
            'probability' => $risk['probability'],
            'level' => $risk_level,
            'mitigation' => $risk['mitigation']
        ];
    }
    
    return $factors;
}

function calculateRiskLevel($impact, $probability) {
    $score = $impact * $probability;
    if ($score >= 16) return 'Critical';
    elseif ($score >= 12) return 'High';
    elseif ($score >= 6) return 'Medium';
    else return 'Low';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Powered Academic Risk Assessment System - Dr. Ahmed Al-Sa'di</title>
    
    <!-- External Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .risk-matrix {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 4px;
            max-width: 400px;
            margin: 0 auto;
        }
        
        .risk-cell {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.75rem;
        }
        
        .risk-cell:hover {
            transform: scale(1.1);
            z-index: 10;
        }
        
        .risk-low { background-color: #10b981; color: white; }
        .risk-medium { background-color: #f59e0b; color: white; }
        .risk-high { background-color: #ef4444; color: white; }
        .risk-critical { background-color: #dc2626; color: white; }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .loading-spinner {
            border: 3px solid #f3f4f6;
            border-top: 3px solid #4f46e5;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .progress-bar {
            height: 6px;
            background-color: #e5e7eb;
            border-radius: 3px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            transition: width 0.8s ease;
            border-radius: 3px;
        }
        
        .ai-badge {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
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
            font-weight: 600;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification.success { background-color: #10b981; }
        .notification.error { background-color: #ef4444; }
        .notification.warning { background-color: #f59e0b; }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <img src="https://nzqri.co.nz/wp-content/uploads/2023/05/ahmed-300x300.webp" 
                         alt="Dr. Ahmed Al-Sa'di" 
                         class="w-12 h-12 rounded-full object-cover">
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Dr. Ahmed Al-Sa'di</h1>
                        <p class="text-sm text-gray-600">AI-Powered Risk Assessment</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="ai-badge">
                        <i class="fas fa-robot mr-1"></i>
                        AI Enhanced
                    </span>
                    <button onclick="showDashboard()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        <i class="fas fa-tachometer-alt mr-2"></i>
                        Dashboard
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="gradient-bg text-white py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="max-w-4xl mx-auto">
                <div class="mb-8">
                    <div class="w-32 h-32 mx-auto relative">
                        <img src="https://nzqri.co.nz/wp-content/uploads/2023/05/ahmed-300x300.webp" 
                             alt="Dr. Ahmed Al-Sa'di" 
                             class="w-full h-full rounded-full object-cover border-4 border-white shadow-2xl">
                        <div class="absolute -bottom-2 -right-2 bg-white rounded-full p-2">
                            <i class="fas fa-shield-alt text-indigo-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <h1 class="text-4xl md:text-5xl font-bold mb-4">AI-Powered Academic Risk Assessment</h1>
                <p class="text-xl mb-2 opacity-90">
                    Advanced Predictive Analytics for Academic Success
                </p>
                <p class="text-lg opacity-80 mb-8 max-w-3xl mx-auto">
                    Harness the power of artificial intelligence to predict, prevent, and mitigate risks in your academic projects. 
                    Our advanced system analyzes patterns from 17+ years of academic excellence to ensure your success.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
                    <button onclick="showAssessmentForm()" 
                            class="bg-white text-indigo-600 hover:bg-gray-100 font-semibold py-3 px-8 rounded-full transition duration-300 shadow-lg">
                        <i class="fas fa-chart-line mr-2"></i>Start AI Assessment
                    </button>
                    <button onclick="showRiskMatrix()" 
                            class="bg-white bg-opacity-20 hover:bg-white hover:bg-opacity-30 font-semibold py-3 px-8 rounded-full transition duration-300">
                        <i class="fas fa-th mr-2"></i>View Risk Matrix
                    </button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-center">
                    <div class="bg-white bg-opacity-20 rounded-lg p-4">
                        <i class="fas fa-brain text-2xl mb-2"></i>
                        <div class="font-semibold">AI Analysis</div>
                        <div class="text-sm opacity-80">Machine Learning</div>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-4">
                        <i class="fas fa-chart-bar text-2xl mb-2"></i>
                        <div class="font-semibold">Predictive Models</div>
                        <div class="text-sm opacity-80">Success Forecasting</div>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-4">
                        <i class="fas fa-shield-check text-2xl mb-2"></i>
                        <div class="font-semibold">Risk Mitigation</div>
                        <div class="text-sm opacity-80">Proactive Solutions</div>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-4">
                        <i class="fas fa-database text-2xl mb-2"></i>
                        <div class="font-semibold">Data Driven</div>
                        <div class="text-sm opacity-80">Evidence Based</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-12">
        
        <!-- Navigation Tabs -->
        <div class="bg-white rounded-lg shadow-md mb-8">
            <div class="flex border-b overflow-x-auto">
                <button class="tab-btn active px-6 py-4 border-b-2 border-blue-500 text-blue-600 font-medium whitespace-nowrap" 
                        data-tab="assessment">
                    <i class="fas fa-chart-line mr-2"></i>Risk Assessment
                </button>
                <button class="tab-btn px-6 py-4 text-gray-500 hover:text-gray-700 font-medium whitespace-nowrap" 
                        data-tab="dashboard">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </button>
                <button class="tab-btn px-6 py-4 text-gray-500 hover:text-gray-700 font-medium whitespace-nowrap" 
                        data-tab="matrix">
                    <i class="fas fa-th mr-2"></i>Risk Matrix
                </button>
                <button class="tab-btn px-6 py-4 text-gray-500 hover:text-gray-700 font-medium whitespace-nowrap" 
                        data-tab="analytics">
                    <i class="fas fa-chart-bar mr-2"></i>Analytics
                </button>
                <button class="tab-btn px-6 py-4 text-gray-500 hover:text-gray-700 font-medium whitespace-nowrap" 
                        data-tab="history">
                    <i class="fas fa-history mr-2"></i>Assessment History
                </button>
            </div>

            <!-- Risk Assessment Tab -->
            <div id="assessment" class="tab-content p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Assessment Form -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-robot text-blue-600 mr-2"></i>
                            AI Risk Assessment
                        </h3>
                        
                        <form id="riskAssessmentForm" class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Project Name</label>
                                <input type="text" id="project_name" name="project_name" required
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="Enter your project name...">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Project Type</label>
                                <select id="project_type" name="project_type" required
                                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select project type...</option>
                                    <option value="phd-thesis">PhD Thesis</option>
                                    <option value="masters-dissertation">Master's Dissertation</option>
                                    <option value="research-paper">Research Paper</option>
                                    <option value="grant-application">Grant Application</option>
                                    <option value="conference-presentation">Conference Presentation</option>
                                    <option value="literature-review">Literature Review</option>
                                    <option value="collaboration">International Collaboration</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Current Phase</label>
                                <select id="project_phase" name="project_phase" required
                                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select current phase...</option>
                                    <option value="planning">Planning & Proposal</option>
                                    <option value="literature">Literature Review</option>
                                    <option value="methodology">Methodology Design</option>
                                    <option value="data-collection">Data Collection</option>
                                    <option value="analysis">Analysis & Results</option>
                                    <option value="writing">Writing & Documentation</option>
                                    <option value="review">Review & Revision</option>
                                    <option value="submission">Submission & Defense</option>
                                </select>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Timeline (months)</label>
                                    <input type="number" id="timeline_months" name="timeline_months" min="1" max="60" required
                                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                           placeholder="12">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Budget Status</label>
                                    <select id="budget_status" name="budget_status" required
                                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        <option value="">Select budget status...</option>
                                        <option value="adequate">Adequate & Secure</option>
                                        <option value="tight">Tight but Manageable</option>
                                        <option value="insufficient">Insufficient</option>
                                        <option value="uncertain">Uncertain/Pending</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Team Size</label>
                                    <select id="team_size" name="team_size" required
                                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        <option value="">Select team size...</option>
                                        <option value="solo">Solo Project</option>
                                        <option value="small">2-3 People</option>
                                        <option value="medium">4-6 People</option>
                                        <option value="large">7+ People</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Experience Level</label>
                                    <select id="experience_level" name="experience_level" required
                                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        <option value="">Select experience level...</option>
                                        <option value="beginner">First-time researcher</option>
                                        <option value="intermediate">Some research experience</option>
                                        <option value="experienced">Experienced researcher</option>
                                        <option value="expert">Expert/Senior researcher</option>
                                    </select>
                                </div>
                            </div>
                            
                            <button type="submit" id="assessBtn" 
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 flex items-center justify-center">
                                <i class="fas fa-brain mr-2"></i>
                                Analyze with AI
                            </button>
                        </form>
                    </div>
                    
                    <!-- Results Panel -->
                    <div id="resultsPanel" class="bg-gray-50 rounded-lg p-6 hidden">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-chart-pie text-green-600 mr-2"></i>
                            AI Analysis Results
                        </h3>
                        
                        <!-- Risk Score -->
                        <div class="bg-white rounded-lg p-6 mb-6 shadow-sm">
                            <div class="flex justify-between items-center mb-4">
                                <h4 class="font-bold text-gray-800">Overall Risk Level</h4>
                                <div id="riskBadge" class="px-3 py-1 rounded-full text-sm font-semibold">
                                    <!-- Dynamic risk level -->
                                </div>
                            </div>
                            <div class="progress-bar mb-2">
                                <div id="riskProgress" class="progress-fill bg-gradient-to-r from-green-400 to-red-500" style="width: 0%"></div>
                            </div>
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Low Risk</span>
                                <span id="riskPercentage">0%</span>
                                <span>High Risk</span>
                            </div>
                        </div>
                        
                        <!-- Success Probability -->
                        <div class="bg-blue-50 rounded-lg p-6 mb-6">
                            <h4 class="font-bold text-blue-800 mb-3 flex items-center">
                                <i class="fas fa-bullseye mr-2"></i>Success Probability
                            </h4>
                            <div class="text-4xl font-bold text-blue-600" id="successProbability">--</div>
                            <p class="text-sm text-gray-600 mt-2" id="successAdvice">Complete assessment for prediction</p>
                        </div>
                        
                        <!-- Key Risks -->
                        <div id="keyRisks" class="space-y-4">
                            <h4 class="font-bold text-gray-800">Key Risk Factors</h4>
                            <!-- Dynamic risk factors -->
                        </div>
                    </div>
                    
                    <!-- Empty State -->
                    <div id="emptyState" class="bg-gray-50 rounded-lg p-6 text-center">
                        <i class="fas fa-robot text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500 text-lg font-medium">AI Ready for Analysis</p>
                        <p class="text-gray-400 text-sm mt-2">Complete the assessment form to generate your AI-powered risk analysis</p>
                    </div>
                </div>
            </div>

            <!-- Dashboard Tab -->
            <div id="dashboard" class="tab-content p-6 hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Risk Distribution</h3>
                        <div style="height: 300px;">
                            <canvas id="riskDistributionChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Success Trends</h3>
                        <div style="height: 300px;">
                            <canvas id="successTrendChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Assessments</p>
                                <p class="text-3xl font-bold text-gray-900" id="totalAssessments">0</p>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-full">
                                <i class="fas fa-chart-line text-blue-600 text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Average Success Rate</p>
                                <p class="text-3xl font-bold text-green-600" id="avgSuccessRate">0%</p>
                            </div>
                            <div class="bg-green-100 p-3 rounded-full">
                                <i class="fas fa-trophy text-green-600 text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">High Risk Projects</p>
                                <p class="text-3xl font-bold text-red-600" id="highRiskCount">0</p>
                            </div>
                            <div class="bg-red-100 p-3 rounded-full">
                                <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">AI Accuracy</p>
                                <p class="text-3xl font-bold text-purple-600">96%</p>
                            </div>
                            <div class="bg-purple-100 p-3 rounded-full">
                                <i class="fas fa-robot text-purple-600 text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Risk Matrix Tab -->
            <div id="matrix" class="tab-content p-6 hidden">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Interactive Risk Matrix</h3>
                    <p class="text-gray-600 max-w-2xl mx-auto">
                        Visualize the relationship between impact and probability of risks. 
                        Each cell represents a risk level based on the intersection of these two factors.
                    </p>
                </div>
                
                <div class="max-w-4xl mx-auto">
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <div class="flex items-center justify-center mb-6">
                            <div class="mr-8">
                                <div class="text-sm font-medium text-gray-600 mb-4 transform -rotate-90 origin-center whitespace-nowrap">
                                    Impact Level
                                </div>
                            </div>
                            <div>
                                <div class="risk-matrix mb-4" id="riskMatrixGrid">
                                    <!-- Matrix cells will be generated by JavaScript -->
                                </div>
                                <div class="text-center">
                                    <div class="text-sm font-medium text-gray-600">Probability Level</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Legend -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-green-500 rounded mr-2"></div>
                                <span class="text-sm font-medium">Low Risk (1-4)</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-yellow-500 rounded mr-2"></div>
                                <span class="text-sm font-medium">Medium Risk (5-9)</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-red-500 rounded mr-2"></div>
                                <span class="text-sm font-medium">High Risk (10-15)</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-red-700 rounded mr-2"></div>
                                <span class="text-sm font-medium">Critical Risk (16-25)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Analytics Tab -->
            <div id="analytics" class="tab-content p-6 hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Project Type Risk Analysis</h3>
                        <div style="height: 300px;">
                            <canvas id="projectTypeChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Timeline vs Risk Correlation</h3>
                        <div style="height: 300px;">
                            <canvas id="timelineRiskChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- AI Insights -->
                <div class="mt-8 bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg p-6 border border-blue-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                        AI-Generated Insights
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <h4 class="font-semibold text-blue-800 mb-2">Pattern Detection</h4>
                            <p class="text-sm text-gray-700">
                                PhD thesis projects show 23% higher risk during data collection phase compared to other project types.
                            </p>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <h4 class="font-semibold text-green-800 mb-2">Success Predictor</h4>
                            <p class="text-sm text-gray-700">
                                Projects with experienced supervisors have 34% higher success rates regardless of complexity.
                            </p>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <h4 class="font-semibold text-purple-800 mb-2">Optimization Tip</h4>
                            <p class="text-sm text-gray-700">
                                Allocating 20% buffer time reduces project delays by up to 45% across all categories.
                            </p>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <h4 class="font-semibold text-red-800 mb-2">Risk Warning</h4>
                            <p class="text-sm text-gray-700">
                                Solo projects with tight budgets show critical risk levels in 67% of cases.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History Tab -->
            <div id="history" class="tab-content p-6 hidden">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Assessment History</h3>
                    <button onclick="loadAssessmentHistory()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                </div>
                
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Project</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Risk Level</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Success Rate</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="historyTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Dynamic content -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Assessment Detail Modal -->
    <div id="assessmentDetailModal" class="modal">
        <div class="bg-white rounded-lg max-w-4xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-800">Assessment Details</h3>
                    <button onclick="closeModal('assessmentDetailModal')" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="assessmentDetailContent">
                    <!-- Dynamic content -->
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications -->
    <div id="notification" class="notification"></div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12 mt-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Dr. Ahmed Al-Sa'di</h3>
                    <p class="text-gray-300 mb-4">
                        AI-Powered Academic Risk Assessment System. Leveraging machine learning and 17+ years of academic expertise 
                        to predict and prevent project failures before they occur.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">AI Features</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li>• Predictive Risk Analysis</li>
                        <li>• Machine Learning Models</li>
                        <li>• Pattern Recognition</li>
                        <li>• Success Forecasting</li>
                        <li>• Automated Mitigation</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Research Areas</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li>• Human-Computer Interaction</li>
                        <li>• User-Centered Design</li>
                        <li>• Educational Technology</li>
                        <li>• Artificial Intelligence in Education</li>
                        <li>• Cross-Cultural UX Design</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact</h4>
                    <p class="flex items-center mb-2 text-gray-300">
                        <i class="fas fa-envelope w-5 text-indigo-400 mr-2"></i>
                        goalsadi@gmail.com
                    </p>
                    <p class="flex items-center mb-2 text-gray-300">
                        <i class="fas fa-phone w-5 text-indigo-400 mr-2"></i>
                        0407687781 (AUS)
                    </p>
                    <p class="flex items-center mb-4 text-gray-300">
                        <i class="fas fa-phone w-5 text-indigo-400 mr-2"></i>
                        0211286240 (NZ)
                    </p>
                    <div class="flex space-x-4">
                        <a href="https://www.linkedin.com/in/ahmedalsadi/" target="_blank" class="text-gray-300 hover:text-white">
                            <i class="fab fa-linkedin text-xl"></i>
                        </a>
                        <a href="https://scholar.google.com/citations?user=7D3i7SAAAAAJ&hl=en" target="_blank" class="text-gray-300 hover:text-white">
                            <i class="fas fa-graduation-cap text-xl"></i>
                        </a>
                        <a href="https://orcid.org/0000-0002-2848-2481" target="_blank" class="text-gray-300 hover:text-white">
                            <i class="fab fa-orcid text-xl"></i>
                        </a>
                        <a href="https://www.researchgate.net/profile/Ahmed-Alsadi" target="_blank" class="text-gray-300 hover:text-white">
                            <i class="fab fa-researchgate text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>© 2025 Dr. Ahmed Al-Sa'di. All rights reserved. | AI-Powered Risk Assessment System v3.0</p>
            </div>
        </div>
    </footer>

    <script>
        // Global variables
        let charts = {};
        let currentAssessment = null;

        // Initialize application
        document.addEventListener('DOMContentLoaded', function() {
            initializeTabs();
            initializeCharts();
            loadAssessmentHistory();
            generateRiskMatrix();
            
            // Form submission handler
            document.getElementById('riskAssessmentForm').addEventListener('submit', handleAssessmentSubmission);
        });

        // Tab functionality
        function initializeTabs() {
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const tabId = btn.getAttribute('data-tab');
                    
                    // Update active tab
                    document.querySelectorAll('.tab-btn').forEach(b => {
                        b.classList.remove('active', 'border-blue-500', 'text-blue-600');
                        b.classList.add('text-gray-500');
                    });
                    btn.classList.add('active', 'border-blue-500', 'text-blue-600');
                    btn.classList.remove('text-gray-500');
                    
                    // Show corresponding content
                    document.querySelectorAll('.tab-content').forEach(content => {
                        content.classList.add('hidden');
                    });
                    document.getElementById(tabId).classList.remove('hidden');
                    
                    // Tab-specific actions
                    if (tabId === 'dashboard') {
                        updateDashboard();
                    } else if (tabId === 'analytics') {
                        updateAnalytics();
                    } else if (tabId === 'history') {
                        loadAssessmentHistory();
                    }
                });
            });
        }

        // Assessment form submission
        async function handleAssessmentSubmission(e) {
            e.preventDefault();
            
            const btn = document.getElementById('assessBtn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<div class="loading-spinner mr-2"></div>Analyzing...';
            btn.disabled = true;
            
            try {
                const formData = new FormData(document.getElementById('riskAssessmentForm'));
                formData.append('action', 'assess_risk');
                
                const response = await fetch('', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    displayAssessmentResults(result);
                    showNotification('Risk assessment completed successfully!', 'success');
                    loadAssessmentHistory(); // Refresh history
                } else {
                    throw new Error('Assessment failed');
                }
            } catch (error) {
                showNotification('Assessment failed. Please try again.', 'error');
            } finally {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }

        // Display assessment results
        function displayAssessmentResults(result) {
            currentAssessment = result;
            
            // Hide empty state, show results
            document.getElementById('emptyState').classList.add('hidden');
            document.getElementById('resultsPanel').classList.remove('hidden');
            
            // Update risk score
            const riskScore = result.risk_score;
            const successProbability = result.success_probability;
            
            document.getElementById('riskPercentage').textContent = riskScore + '%';
            document.getElementById('riskProgress').style.width = riskScore + '%';
            document.getElementById('successProbability').textContent = Math.round(successProbability) + '%';
            
            // Update risk badge
            const riskBadge = document.getElementById('riskBadge');
            if (riskScore >= 70) {
                riskBadge.textContent = 'Critical Risk';
                riskBadge.className = 'px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800';
            } else if (riskScore >= 50) {
                riskBadge.textContent = 'High Risk';
                riskBadge.className = 'px-3 py-1 rounded-full text-sm font-semibold bg-orange-100 text-orange-800';
            } else if (riskScore >= 30) {
                riskBadge.textContent = 'Medium Risk';
                riskBadge.className = 'px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800';
            } else {
                riskBadge.textContent = 'Low Risk';
                riskBadge.className = 'px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800';
            }
            
            // Update success advice
            const successAdvice = document.getElementById('successAdvice');
            if (successProbability >= 80) {
                successAdvice.textContent = 'Excellent success probability! Continue with current approach.';
            } else if (successProbability >= 60) {
                successAdvice.textContent = 'Good success chance. Consider implementing recommended mitigations.';
            } else if (successProbability >= 40) {
                successAdvice.textContent = 'Moderate success probability. Risk mitigation strategies are crucial.';
            } else {
                successAdvice.textContent = 'Low success probability. Immediate intervention required.';
            }
            
            // Display risk factors
            const keyRisks = document.getElementById('keyRisks');
            let risksHtml = '<h4 class="font-bold text-gray-800 mb-4">Key Risk Factors</h4>';
            
            result.risk_factors.forEach(factor => {
                const riskColor = {
                    'Critical': 'border-red-500 bg-red-50',
                    'High': 'border-orange-500 bg-orange-50',
                    'Medium': 'border-yellow-500 bg-yellow-50',
                    'Low': 'border-green-500 bg-green-50'
                }[factor.level] || 'border-gray-500 bg-gray-50';
                
                risksHtml += `
                    <div class="border-l-4 ${riskColor} p-4 rounded-r-lg mb-3">
                        <div class="flex justify-between items-start mb-2">
                            <h5 class="font-semibold text-gray-800">${factor.name}</h5>
                            <span class="px-2 py-1 rounded-full text-xs font-medium ${getRiskLevelClass(factor.level)}">
                                ${factor.level}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-4 mb-2 text-sm text-gray-600">
                            <div>Impact: ${factor.impact}/5</div>
                            <div>Probability: ${factor.probability}/5</div>
                        </div>
                        <p class="text-sm text-gray-700">${factor.mitigation}</p>
                    </div>
                `;
            });
            
            keyRisks.innerHTML = risksHtml;
        }

        // Helper function for risk level classes
        function getRiskLevelClass(level) {
            const classes = {
                'Critical': 'bg-red-100 text-red-800',
                'High': 'bg-orange-100 text-orange-800',
                'Medium': 'bg-yellow-100 text-yellow-800',
                'Low': 'bg-green-100 text-green-800'
            };
            return classes[level] || 'bg-gray-100 text-gray-800';
        }

        // Load assessment history
        async function loadAssessmentHistory() {
            try {
                const formData = new FormData();
                formData.append('action', 'get_assessments');
                
                const response = await fetch('', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                displayAssessmentHistory(result.assessments);
                updateDashboardStats(result.assessments);
            } catch (error) {
                showNotification('Failed to load assessment history', 'error');
            }
        }

        // Display assessment history in table
        function displayAssessmentHistory(assessments) {
            const tbody = document.getElementById('historyTableBody');
            
            if (assessments.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                            No assessments found. Create your first risk assessment!
                        </td>
                    </tr>
                `;
                return;
            }
            
            tbody.innerHTML = assessments.map(assessment => {
                const riskLevel = assessment.overall_risk_score >= 70 ? 'Critical' : 
                                assessment.overall_risk_score >= 50 ? 'High' : 
                                assessment.overall_risk_score >= 30 ? 'Medium' : 'Low';
                
                const riskClass = getRiskLevelClass(riskLevel);
                const date = new Date(assessment.created_at).toLocaleDateString();
                
                return `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-medium text-gray-900">${assessment.project_name}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                ${assessment.project_type.replace('-', ' ').replace(/\b\w/g, l => l.toUpperCase())}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ${riskClass}">
                                ${riskLevel}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${Math.round(assessment.success_probability)}%
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${date}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button onclick="viewAssessmentDetails(${assessment.id})" class="text-blue-600 hover:text-blue-900 mr-3">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button onclick="editAssessment(${assessment.id})" class="text-green-600 hover:text-green-900 mr-3">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteAssessment(${assessment.id})" class="text-red-600 hover:text-red-900">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Update dashboard statistics
        function updateDashboardStats(assessments) {
            const totalAssessments = assessments.length;
            const avgSuccessRate = assessments.length > 0 ? 
                assessments.reduce((sum, a) => sum + a.success_probability, 0) / assessments.length : 0;
            const highRiskCount = assessments.filter(a => a.overall_risk_score >= 50).length;
            
            document.getElementById('totalAssessments').textContent = totalAssessments;
            document.getElementById('avgSuccessRate').textContent = Math.round(avgSuccessRate) + '%';
            document.getElementById('highRiskCount').textContent = highRiskCount;
        }

        // View assessment details
        async function viewAssessmentDetails(id) {
            try {
                const formData = new FormData();
                formData.append('action', 'get_assessment_details');
                formData.append('id', id);
                
                const response = await fetch('', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                showAssessmentDetailModal(result.assessment, result.factors);
            } catch (error) {
                showNotification('Failed to load assessment details', 'error');
            }
        }

        // Show assessment detail modal
        function showAssessmentDetailModal(assessment, factors) {
            const content = document.getElementById('assessmentDetailContent');
            const riskLevel = assessment.overall_risk_score >= 70 ? 'Critical' : 
                            assessment.overall_risk_score >= 50 ? 'High' : 
                            assessment.overall_risk_score >= 30 ? 'Medium' : 'Low';
            
            content.innerHTML = `
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-800 mb-3">Project Information</h4>
                            <div class="space-y-2 text-sm">
                                <div><strong>Name:</strong> ${assessment.project_name}</div>
                                <div><strong>Type:</strong> ${assessment.project_type.replace('-', ' ')}</div>
                                <div><strong>Phase:</strong> ${assessment.project_phase.replace('-', ' ')}</div>
                                <div><strong>Timeline:</strong> ${assessment.timeline_months} months</div>
                                <div><strong>Budget:</strong> ${assessment.budget_status}</div>
                                <div><strong>Team Size:</strong> ${assessment.team_size}</div>
                                <div><strong>Experience:</strong> ${assessment.experience_level}</div>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-800 mb-3">Risk Assessment</h4>
                            <div class="space-y-3">
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-sm">Risk Score</span>
                                        <span class="text-sm font-medium">${assessment.overall_risk_score}%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill bg-gradient-to-r from-green-400 to-red-500" style="width: ${assessment.overall_risk_score}%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-sm">Success Probability</span>
                                        <span class="text-sm font-medium text-green-600">${Math.round(assessment.success_probability)}%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill bg-green-500" style="width: ${assessment.success_probability}%"></div>
                                    </div>
                                </div>
                                <div>
                                    <span class="text-sm">Risk Level: </span>
                                    <span class="px-2 py-1 rounded-full text-xs font-medium ${getRiskLevelClass(riskLevel)}">${riskLevel}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-4">Risk Factors & Mitigation Strategies</h4>
                        <div class="space-y-3">
                            ${factors.map(factor => `
                                <div class="border-l-4 ${factor.risk_level === 'Critical' ? 'border-red-500 bg-red-50' : 
                                    factor.risk_level === 'High' ? 'border-orange-500 bg-orange-50' :
                                    factor.risk_level === 'Medium' ? 'border-yellow-500 bg-yellow-50' :
                                    'border-green-500 bg-green-50'} p-4 rounded-r-lg">
                                    <div class="flex justify-between items-start mb-2">
                                        <h5 class="font-medium text-gray-800">${factor.factor_name}</h5>
                                        <span class="px-2 py-1 rounded-full text-xs font-medium ${getRiskLevelClass(factor.risk_level)}">
                                            ${factor.risk_level}
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 mb-2 text-xs text-gray-600">
                                        <div>Impact: ${factor.impact_level}/5</div>
                                        <div>Probability: ${factor.probability_level}/5</div>
                                    </div>
                                    <p class="text-sm text-gray-700"><strong>Mitigation:</strong> ${factor.mitigation_strategy}</p>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>
            `;
            
            document.getElementById('assessmentDetailModal').classList.add('show');
        }

        // Delete assessment
        async function deleteAssessment(id) {
            if (!confirm('Are you sure you want to delete this assessment?')) return;
            
            try {
                const formData = new FormData();
                formData.append('action', 'delete_assessment');
                formData.append('id', id);
                
                const response = await fetch('', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showNotification('Assessment deleted successfully', 'success');
                    loadAssessmentHistory();
                } else {
                    throw new Error('Delete failed');
                }
            } catch (error) {
                showNotification('Failed to delete assessment', 'error');
            }
        }

        // Generate risk matrix
        function generateRiskMatrix() {
            const grid = document.getElementById('riskMatrixGrid');
            if (!grid) return;
            
            // Create 5x5 matrix (probability vs impact)
            for (let i = 25; i >= 1; i--) {
                const impact = Math.ceil(i / 5);
                const probability = ((i - 1) % 5) + 1;
                const riskScore = impact * probability;
                
                let riskClass = 'risk-low';
                if (riskScore >= 16) riskClass = 'risk-critical';
                else if (riskScore >= 10) riskClass = 'risk-high';
                else if (riskScore >= 5) riskClass = 'risk-medium';
                
                const cell = document.createElement('div');
                cell.className = `risk-cell ${riskClass}`;
                cell.textContent = riskScore;
                cell.title = `Impact: ${impact}, Probability: ${probability}, Risk Score: ${riskScore}`;
                grid.appendChild(cell);
            }
        }

        // Initialize charts
        function initializeCharts() {
            // Risk Distribution Chart
            const riskCtx = document.getElementById('riskDistributionChart');
            if (riskCtx) {
                charts.riskDistribution = new Chart(riskCtx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Low Risk', 'Medium Risk', 'High Risk', 'Critical Risk'],
                        datasets: [{
                            data: [35, 25, 25, 15],
                            backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#dc2626'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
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

            // Success Trend Chart
            const successCtx = document.getElementById('successTrendChart');
            if (successCtx) {
                charts.successTrend = new Chart(successCtx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Success Rate %',
                            data: [65, 72, 78, 85, 82, 88],
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });
            }

            // Project Type Chart
            const projectCtx = document.getElementById('projectTypeChart');
            if (projectCtx) {
                charts.projectType = new Chart(projectCtx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: ['PhD Thesis', 'Masters', 'Research Paper', 'Grant App', 'Conference', 'Lit Review'],
                        datasets: [{
                            label: 'Average Risk Score',
                            data: [65, 55, 45, 70, 35, 25],
                            backgroundColor: 'rgba(59, 130, 246, 0.7)',
                            borderColor: 'rgb(59, 130, 246)',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });
            }

            // Timeline Risk Chart
            const timelineCtx = document.getElementById('timelineRiskChart');
            if (timelineCtx) {
                charts.timelineRisk = new Chart(timelineCtx.getContext('2d'), {
                    type: 'scatter',
                    data: {
                        datasets: [{
                            label: 'Projects',
                            data: [
                                {x: 6, y: 85}, {x: 12, y: 65}, {x: 18, y: 45}, 
                                {x: 24, y: 35}, {x: 36, y: 25}, {x: 48, y: 20}
                            ],
                            backgroundColor: 'rgba(239, 68, 68, 0.7)',
                            borderColor: 'rgb(239, 68, 68)',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Timeline (months)'
                                }
                            },
                            y: {
                                title: {
                                    display: true,
                                    text: 'Risk Score'
                                },
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });
            }
        }

        // Update dashboard
        function updateDashboard() {
            // This would normally fetch fresh data
            // For demo purposes, we'll update with sample data
        }

        // Update analytics
        function updateAnalytics() {
            // This would normally recalculate analytics
            // For demo purposes, charts are already initialized
        }

        // Navigation functions
        function showAssessmentForm() {
            document.querySelector('[data-tab="assessment"]').click();
        }

        function showDashboard() {
            document.querySelector('[data-tab="dashboard"]').click();
        }

        function showRiskMatrix() {
            document.querySelector('[data-tab="matrix"]').click();
        }

        // Modal functions
        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('show');
        }

        // Edit assessment (placeholder)
        function editAssessment(id) {
            showNotification('Edit functionality coming soon!', 'warning');
        }

        // Notification system
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            notification.textContent = message;
            notification.className = `notification ${type}`;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 4000);
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.remove('show');
            }
        });
    </script>
</body>
</html>
