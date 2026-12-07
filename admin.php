<?php
session_start();
$secret = 'admin123';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    if ($_POST['password'] === $secret) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $error = "Invalid password";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

$isLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Admin Dashboard</title>
    <link rel="stylesheet" href="dist/output.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .toggle-checkbox:checked {
            right: 0;
            border-color: #3b82f6;
        }
        .toggle-checkbox:checked + .toggle-label {
            background-color: #3b82f6;
        }
        .toggle-checkbox {
            right: 0;
            z-index: 1;
            border-color: #e5e7eb;
            transition: all 0.3s;
        }
        .toggle-label {
            width: 3rem;
            height: 1.5rem;
            background-color: #e5e7eb;
            border-radius: 9999px;
            transition: all 0.3s;
        }
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 <?php echo $isLoggedIn ? 'h-screen overflow-hidden flex' : ''; ?>">

<?php if (!$isLoggedIn): ?>
    <!-- Premium Login Page -->
    <div class="relative flex items-center justify-center min-h-screen bg-gray-900 overflow-hidden w-full">
        <!-- Background Elements -->
        <div class="absolute inset-0 z-0 flex items-center justify-center">
            <div class="absolute w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-2xl opacity-20 animate-blob translate-x-[-100px] translate-y-[-50px]"></div>
            <div class="absolute w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-2xl opacity-20 animate-blob animation-delay-2000 translate-x-[100px] translate-y-[50px]"></div>
            <div class="absolute w-72 h-72 bg-indigo-500 rounded-full mix-blend-multiply filter blur-2xl opacity-20 animate-blob animation-delay-4000 translate-y-[100px]"></div>
        </div>

        <div class="relative z-10 bg-white/10 backdrop-blur-xl border border-white/20 p-8 rounded-[2rem] shadow-[0_8px_32px_0_rgba(0,0,0,0.37)] w-96 max-w-[90%] overflow-hidden">
            <div class="text-center mb-8">
                <!-- User Profile Image -->
                <div class="relative inline-block mb-4 group">
                    <div class="absolute inset-0 rounded-full border-[3px] border-blue-400 border-dashed animate-[spin_10s_linear_infinite] opacity-50 scale-110 group-hover:border-purple-400 transition-colors"></div>
                    <img src="assets/img/home/me.jpg" alt="Mohamed Abdul Azeem" class="w-24 h-24 rounded-full object-cover shadow-2xl mx-auto border-4 border-white/10 relative z-10">
                </div>
                <h2 class="text-3xl font-black text-white tracking-tight">Welcome Back!</h2>
                <p class="text-gray-300 mt-2 text-sm">Please verify your identity to continue.</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="bg-red-500/20 border border-red-500/50 text-red-200 p-3 rounded-xl mb-6 text-sm text-center backdrop-blur-sm animate-pulse">
                    <i class="ri-error-warning-line mr-1"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="admin.php">
                <div class="mb-8">
                    <div class="relative group">
                        <i class="ri-lock-password-line absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 group-focus-within:text-blue-400 transition-colors text-lg"></i>
                        <input type="password" id="password" name="password" placeholder="Enter Secret Password" class="w-full pl-12 pr-4 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-gray-400 focus:bg-white/10 focus:border-blue-400 focus:ring-2 focus:ring-blue-400/20 outline-none transition-all shadow-inner" required autocomplete="off">
                    </div>
                </div>
                <button type="submit" name="login" class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-4 px-4 rounded-2xl transition-all duration-300 transform hover:-translate-y-1 hover:shadow-[0_10px_20px_rgba(59,130,246,0.3)] flex items-center justify-center gap-3">
                    Unlock Dashboard <i class="ri-arrow-right-line text-xl"></i>
                </button>
            </form>
            
            <div class="mt-8 text-center text-xs text-gray-400 flex items-center justify-center gap-2">
                <i class="ri-shield-check-fill text-green-400"></i> Secure Admin Portal
            </div>
        </div>
    </div>
<?php else: ?>

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white flex-col h-full hidden md:flex shrink-0">
        <div class="p-6 flex items-center gap-3 border-b border-gray-800">
            <div class="p-2 bg-blue-600 rounded-lg">
                <i class="ri-dashboard-2-fill text-white text-xl"></i>
            </div>
            <h1 class="text-xl font-bold">Admin Panel</h1>
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="#" data-tab="projects" onclick="switchTab('projects'); return false;" class="tab-link flex items-center gap-3 bg-blue-600 text-white px-4 py-3 rounded-xl font-medium transition-colors">
                <i class="ri-folder-open-fill text-lg"></i> Projects
            </a>
            <a href="#" data-tab="testimonials" onclick="switchTab('testimonials'); return false;" class="tab-link flex items-center gap-3 text-gray-400 hover:bg-gray-800 hover:text-white px-4 py-3 rounded-xl font-medium transition-colors">
                <i class="ri-chat-quote-fill text-lg"></i> Testimonials
            </a>
            <a href="/" target="_blank" class="flex items-center gap-3 text-gray-400 hover:bg-gray-800 hover:text-white px-4 py-3 rounded-xl font-medium transition-colors">
                <i class="ri-global-line text-lg"></i> View Site
            </a>
        </nav>
        <div class="p-4 border-t border-gray-800">
            <div class="flex items-center gap-3 px-4 py-2">
                <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-sm font-bold">A</div>
                <div>
                    <p class="text-sm font-bold">Azeem Khder</p>
                    <p class="text-xs text-gray-400">Administrator</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-full overflow-hidden relative">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-100 px-6 py-4 flex justify-between items-center z-10 shrink-0">
            <div class="flex items-center gap-4">
                <button class="md:hidden text-gray-500 hover:text-gray-900 text-2xl">
                    <i class="ri-menu-line"></i>
                </button>
                <h2 class="text-xl font-bold text-gray-800" id="pageTitle">Manage Projects</h2>
            </div>
            <div class="flex gap-3">
                <button onclick="currentTab === 'projects' ? loadProjects() : loadTestimonials()" class="text-gray-500 hover:text-blue-600 p-2 rounded-lg hover:bg-blue-50 transition-all" title="Refresh">
                    <i class="ri-refresh-line text-xl"></i>
                </button>
                <button id="newProjectBtn" onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl font-bold flex items-center gap-2 transition-all shadow-md hover:shadow-lg">
                    <i class="ri-add-line text-lg"></i> <span class="hidden sm:inline">New Project</span>
                </button>
                <a href="?logout=1" class="text-gray-500 hover:text-red-600 px-4 py-2 rounded-xl hover:bg-red-50 transition-all flex items-center gap-2 font-semibold">
                    <i class="ri-logout-circle-r-line text-lg"></i> <span class="hidden sm:inline">Logout</span>
                </a>
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            <!-- Mobile tab switcher (sidebar is hidden on small screens) -->
            <div class="md:hidden flex gap-2 mb-6 bg-white p-1.5 rounded-xl border border-gray-200">
                <button data-tab="projects" onclick="switchTab('projects')" class="tab-link flex-1 py-2 rounded-lg font-bold text-sm bg-blue-600 text-white">Projects</button>
                <button data-tab="testimonials" onclick="switchTab('testimonials')" class="tab-link flex-1 py-2 rounded-lg font-bold text-sm text-gray-500">Testimonials</button>
            </div>

            <!-- Projects View -->
            <div id="projectsView">
                <div id="projectsGrid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <!-- Projects injected here -->
                    <div class="col-span-full text-center py-20 text-gray-400">
                        <i class="ri-loader-4-line animate-spin text-4xl"></i>
                        <p class="mt-4 font-medium">Loading projects...</p>
                    </div>
                </div>
            </div>

            <!-- Testimonials View -->
            <div id="testimonialsView" class="hidden space-y-6">
                <!-- Uploader -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-black text-lg text-gray-900 mb-1 flex items-center gap-2"><i class="ri-image-add-fill text-blue-600"></i> Upload Testimonial Images</h3>
                    <p class="text-sm text-gray-500 mb-5">Screenshots of client reviews / chats. You can select multiple images at once.</p>

                    <form id="testimonialForm" class="space-y-4">
                        <input type="hidden" name="secret" value="<?php echo $secret; ?>">

                        <div id="tDropZone" onclick="document.getElementById('tImages').click()" class="flex flex-col items-center justify-center px-6 py-10 border-2 border-gray-300 border-dashed rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all bg-gray-50 cursor-pointer text-center">
                            <i class="ri-upload-cloud-2-fill text-5xl text-blue-500"></i>
                            <p class="mt-2 text-sm font-bold text-gray-700"><span class="text-blue-600">Click to choose</span> or drag &amp; drop images here</p>
                            <p class="text-xs text-gray-500 mt-1">PNG, JPG, WEBP, GIF — up to 5MB each</p>
                            <input id="tImages" name="images[]" type="file" accept="image/*" multiple class="sr-only">
                        </div>

                        <div id="tPreviews" class="hidden grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-3"></div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <div class="relative flex-1">
                                <i class="ri-user-3-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="clientName" maxlength="80" placeholder="Client name (optional)" class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium text-gray-800">
                            </div>
                            <button type="submit" id="tSubmitBtn" class="bg-gray-900 hover:bg-black text-white font-bold py-2.5 px-6 rounded-xl transition-all shadow-md flex items-center justify-center gap-2">
                                <i class="ri-upload-2-line"></i> Upload
                            </button>
                        </div>
                        <div id="tStatus" class="hidden rounded-xl p-3 text-sm font-bold text-center"></div>
                    </form>
                </div>

                <!-- List -->
                <div id="testimonialsGrid" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5"></div>
            </div>
        </main>
    </div>

    <!-- Modal Form -->
    <div id="projectModal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4 sm:p-6 opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl w-full max-w-3xl max-h-[90vh] flex flex-col shadow-2xl relative transform scale-95 transition-transform duration-300" id="modalContent">
            
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center shrink-0">
                <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2" id="modalTitle">
                    <i class="ri-folder-add-fill text-blue-600"></i> Create New Project
                </h2>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-700 hover:bg-gray-100 p-2 rounded-full transition-colors">
                    <i class="ri-close-line text-2xl"></i>
                </button>
            </div>
            
            <div class="p-6 overflow-y-auto flex-1">
                <form id="addProjectForm" class="space-y-5">
                    <input type="hidden" name="id" id="projectId" value="">
                    <input type="hidden" name="secret" value="<?php echo $secret; ?>">
                    <input type="hidden" name="technologies" id="hiddenTechnologies" value="">
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Project Title</label>
                            <input type="text" name="title" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium text-gray-800" placeholder="e.g., E-Commerce App">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Category</label>
                            <select name="category" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all bg-white font-medium text-gray-800">
                                <option value="category4">React / Advanced</option>
                                <option value="category3">Bootstrap</option>
                                <option value="category2">JavaScript</option>
                                <option value="category1">HTML & CSS</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Country / Region</label>
                            <select name="country" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all bg-white font-medium text-gray-800">
                                <option value="">🌍 Global / None</option>
                                <option value="assets/flag/egypt.png">🇪🇬 Egypt</option>
                                <option value="assets/flag/sar.jpg">🇸🇦 Saudi Arabia</option>
                                <option value="assets/flag/aed.jpg">🇦🇪 UAE</option>
                                <option value="assets/flag/kwd.jpg">🇰🇼 Kuwait</option>
                                <option value="assets/flag/qar.jpg">🇶🇦 Qatar</option>
                                <option value="assets/flag/bhd.jpg">🇧🇭 Bahrain</option>
                            </select>
                        </div>
                    </div>

                    <!-- Visual Tech Selector -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Technologies Used</label>
                        <div class="p-4 bg-gray-50 border border-gray-200 rounded-xl">
                            <div class="flex flex-wrap gap-2" id="techContainer">
                                <!-- Tech pills injected via JS -->
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2"><i class="ri-information-line"></i> Click a technology to select/deselect it.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">GitHub Link</label>
                            <div class="relative">
                                <i class="ri-github-fill absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
                                <input type="url" name="githubLink" class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium text-gray-800" placeholder="https://github.com/...">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Live Preview Link</label>
                            <div class="relative">
                                <i class="ri-link absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
                                <input type="url" name="previewLink" class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium text-gray-800" placeholder="https://...">
                            </div>
                        </div>
                    </div>

                    <!-- Toggles -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 bg-blue-50/50 p-4 rounded-xl border border-blue-100">
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-bold text-gray-700 cursor-pointer" for="isActiveToggle">
                                <i class="ri-eye-line text-blue-600 mr-1"></i> Active (Visible)
                            </label>
                            <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
                                <input type="checkbox" name="isActive" id="isActiveToggle" value="true" checked class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"/>
                                <label for="isActiveToggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-bold text-gray-700 cursor-pointer" for="isFeaturedToggle">
                                <i class="ri-star-fill text-yellow-500 mr-1"></i> Featured Project
                            </label>
                            <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
                                <input type="checkbox" name="isFeatured" id="isFeaturedToggle" value="true" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"/>
                                <label for="isFeaturedToggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-bold text-gray-700 cursor-pointer" for="isInProgressToggle">
                                <i class="ri-tools-fill text-orange-500 mr-1"></i> Under Work
                            </label>
                            <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
                                <input type="checkbox" name="isInProgress" id="isInProgressToggle" value="true" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"/>
                                <label for="isInProgressToggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-bold text-gray-700 cursor-pointer" for="hasIssueToggle">
                                <i class="ri-error-warning-fill text-red-500 mr-1"></i> Issue Now
                            </label>
                            <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
                                <input type="checkbox" name="hasIssue" id="hasIssueToggle" value="true" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"/>
                                <label for="hasIssueToggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Project Images <span class="text-red-500">*</span></label>
                        <p class="text-xs text-gray-500 mb-2"><i class="ri-information-line"></i> The <b>first</b> image is the cover. Use the arrows to reorder.</p>
                        <!-- Gallery: existing + newly added images (rendered by JS) -->
                        <div id="galleryGrid" class="grid grid-cols-3 sm:grid-cols-4 gap-3 mb-3"></div>
                        <div class="flex justify-center px-6 py-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all bg-gray-50 cursor-pointer" id="dropZone" onclick="document.getElementById('imageUpload').click()">
                            <div class="space-y-1 text-center">
                                <i class="ri-image-add-fill text-4xl text-blue-500"></i>
                                <div class="text-sm text-gray-600 font-medium">
                                    <span class="text-blue-600">Click to add images</span> or drag &amp; drop
                                </div>
                                <p class="text-xs text-gray-500">You can select multiple — PNG, JPG, WEBP</p>
                            </div>
                            <input id="imageUpload" type="file" class="sr-only" accept="image/*" multiple onchange="addGalleryFiles(this.files); this.value='';">
                        </div>
                    </div>

                    <div id="statusMsg" class="hidden rounded-lg p-4 text-sm font-bold text-center"></div>

                </form>
            </div>
            
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-end gap-3 shrink-0 rounded-b-2xl">
                <button type="button" onclick="closeModal()" class="px-5 py-2.5 rounded-xl font-bold text-gray-600 hover:bg-gray-200 transition-colors">
                    Cancel
                </button>
                <button type="submit" form="addProjectForm" id="submitBtn" class="bg-gray-900 hover:bg-black text-white font-bold py-2.5 px-6 rounded-xl transition-all shadow-md flex items-center gap-2">
                    <i class="ri-save-3-line"></i> Save Project
                </button>
            </div>
            
        </div>
    </div>

    <script>
        const secret = "<?php echo $secret; ?>";
        
        // Visual Tech Selector Logic
        const techList = [
            { name: 'HTML', color: '#e44d25' },
            { name: 'CSS', color: '#264de4' },
            { name: 'JavaScript', color: '#fed600' },
            { name: 'React', color: '#60d8f1' },
            { name: 'Next.js', color: '#000000' },
            { name: 'Tailwind', color: '#39bcf9' },
            { name: 'Bootstrap', color: '#7511f7' },
            { name: 'Vite', color: '#a052f3' },
            { name: 'Redux', color: '#764abc' },
            { name: 'TypeScript', color: '#3178c6' },
            { name: 'Firebase', color: '#ffca28' },
            { name: 'Figma', color: '#f24e1e' },
            { name: 'Postman', color: '#ff6c37' },
            { name: 'Sass', color: '#cc6699' },
            { name: 'PHP', color: '#7377ad' }
        ];

        let selectedTechs = new Set();

        function renderTechSelector() {
            const container = document.getElementById('techContainer');
            container.innerHTML = '';
            document.getElementById('hiddenTechnologies').value = Array.from(selectedTechs).join(', ');
            
            techList.forEach(tech => {
                const btn = document.createElement('button');
                btn.type = 'button';
                const isSelected = selectedTechs.has(tech.name);
                
                btn.className = `px-3 py-1.5 rounded-full text-sm font-bold border-2 transition-all flex items-center gap-1.5 ${isSelected ? 'shadow-md scale-105' : 'bg-white text-gray-500 border-gray-200 hover:border-gray-300'}`;
                
                if (isSelected) {
                    btn.style.backgroundColor = tech.color;
                    btn.style.borderColor = tech.color;
                    btn.style.color = (tech.name === 'JavaScript' || tech.name === 'Firebase') ? '#000' : '#fff';
                    btn.innerHTML = `<i class="ri-check-line"></i> ${tech.name}`;
                } else {
                    btn.innerHTML = `<span class="w-2.5 h-2.5 rounded-full" style="background-color: ${tech.color}"></span> ${tech.name}`;
                }

                btn.onclick = () => {
                    if (isSelected) selectedTechs.delete(tech.name);
                    else selectedTechs.add(tech.name);
                    renderTechSelector();
                };
                
                container.appendChild(btn);
            });
        }
        renderTechSelector();

        // Modal Logic
        const modal = document.getElementById('projectModal');
        const modalContent = document.getElementById('modalContent');
        
        function openModal(isEdit = false) {
            if (!isEdit) {
                document.getElementById('addProjectForm').reset();
                document.getElementById('projectId').value = '';
                document.getElementById('modalTitle').innerHTML = '<i class="ri-folder-add-fill text-blue-600"></i> Create New Project';
                selectedTechs.clear();
                renderTechSelector();
                setGallery([]);
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            // Trigger reflow
            void modal.offsetWidth;
            modal.classList.remove('opacity-0');
            modalContent.classList.remove('scale-95');
            modalContent.classList.add('scale-100');
        }

        function editProject(id) {
            const p = allProjects.find(proj => proj.id === id);
            if (!p) return;

            document.getElementById('projectId').value = p.id;
            const form = document.getElementById('addProjectForm');
            form.elements['title'].value = p.title || '';
            form.elements['category'].value = p.category || '';
            if (form.elements['country']) form.elements['country'].value = p.country || '';
            form.elements['githubLink'].value = p.githubLink || '';
            form.elements['previewLink'].value = p.previewLink || '';
            form.elements['isActive'].checked = p.isActive !== false;
            form.elements['isFeatured'].checked = p.isFeatured === true;
            form.elements['isInProgress'].checked = p.isInProgress === true;
            form.elements['hasIssue'].checked = p.hasIssue === true;

            selectedTechs.clear();
            if (p.technologies) {
                p.technologies.forEach(t => selectedTechs.add(t));
            }
            renderTechSelector();

            document.getElementById('modalTitle').innerHTML = '<i class="ri-edit-fill text-blue-600"></i> Edit Project';
            
            // Load existing images into the gallery manager
            const existing = (p.images && p.images.length) ? p.images : (p.image ? [p.image] : []);
            setGallery(existing);

            openModal(true);
        }

        function closeModal() {
            modal.classList.add('opacity-0');
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }

        // ================= Project gallery manager =================
        // Each item: { type: 'existing', src: 'assets/...' } or { type: 'new', file: File, src: blobURL }
        let gallery = [];

        function setGallery(paths) {
            gallery.forEach(g => g.type === 'new' && URL.revokeObjectURL(g.src));
            gallery = paths.map(src => ({ type: 'existing', src }));
            renderGallery();
        }

        function addGalleryFiles(files) {
            Array.from(files).filter(f => f.type.startsWith('image/')).forEach(file => {
                gallery.push({ type: 'new', file, src: URL.createObjectURL(file) });
            });
            renderGallery();
        }

        function moveGalleryItem(i, dir) {
            const j = i + dir;
            if (j < 0 || j >= gallery.length) return;
            [gallery[i], gallery[j]] = [gallery[j], gallery[i]];
            renderGallery();
        }

        function removeGalleryItem(i) {
            const [item] = gallery.splice(i, 1);
            if (item && item.type === 'new') URL.revokeObjectURL(item.src);
            renderGallery();
        }

        function renderGallery() {
            const grid = document.getElementById('galleryGrid');
            grid.innerHTML = '';
            grid.classList.toggle('hidden', gallery.length === 0);
            gallery.forEach((item, i) => {
                const el = document.createElement('div');
                el.className = `relative aspect-[4/3] rounded-xl overflow-hidden border-2 ${i === 0 ? 'border-blue-500' : 'border-gray-200'} bg-gray-100 group`;
                el.innerHTML = `
                    <img src="${item.src}" class="w-full h-full object-cover">
                    ${i === 0 ? '<span class="absolute top-1 left-1 bg-blue-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">COVER</span>' : ''}
                    ${item.type === 'new' ? '<span class="absolute bottom-1 left-1 bg-green-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">NEW</span>' : ''}
                    <button type="button" data-act="remove" class="absolute top-1 right-1 bg-red-600 hover:bg-red-700 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm shadow" title="Remove"><i class="ri-close-line"></i></button>
                    <div class="absolute bottom-1 right-1 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button type="button" data-act="left" class="bg-white/90 hover:bg-white w-6 h-6 rounded-full flex items-center justify-center text-sm shadow ${i === 0 ? 'hidden' : ''}" title="Move left"><i class="ri-arrow-left-s-line"></i></button>
                        <button type="button" data-act="right" class="bg-white/90 hover:bg-white w-6 h-6 rounded-full flex items-center justify-center text-sm shadow ${i === gallery.length - 1 ? 'hidden' : ''}" title="Move right"><i class="ri-arrow-right-s-line"></i></button>
                    </div>`;
                el.querySelector('[data-act="remove"]').onclick = () => removeGalleryItem(i);
                el.querySelector('[data-act="left"]').onclick = () => moveGalleryItem(i, -1);
                el.querySelector('[data-act="right"]').onclick = () => moveGalleryItem(i, 1);
                grid.appendChild(el);
            });
        }

        // Drag & drop onto the drop zone
        (function () {
            const dz = document.getElementById('dropZone');
            ['dragenter', 'dragover'].forEach(ev => dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.add('border-blue-500', 'bg-blue-50'); }));
            ['dragleave', 'drop'].forEach(ev => dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.remove('border-blue-500', 'bg-blue-50'); }));
            dz.addEventListener('drop', e => addGalleryFiles(e.dataTransfer.files));
        })();

        async function toggleStatus(id, field, currentValue) {
            try {
                const res = await fetch('api/projects.php', {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        secret: secret,
                        id: id,
                        field: field,
                        value: !currentValue
                    })
                });
                if (res.ok) {
                    loadProjects(); // reload to reflect changes
                } else {
                    alert('Error updating status');
                }
            } catch (err) {
                console.error(err);
                alert('Network error');
            }
        }

        let allProjects = [];

        async function loadProjects() {
            const grid = document.getElementById('projectsGrid');
            try {
                const res = await fetch('api/projects.php');
                allProjects = await res.json();
                const projects = allProjects;
                
                grid.innerHTML = '';
                
                if (projects.length === 0) {
                    grid.innerHTML = `<div class="col-span-full text-center py-20 text-gray-500 font-medium bg-white rounded-2xl border border-dashed border-gray-300">No projects found. Create your first one!</div>`;
                    return;
                }

                projects.forEach(p => {
                    const card = document.createElement('div');
                    card.className = 'bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all relative group flex flex-col h-full';
                    
                    const techs = p.technologies.map((t, i) => {
                        const color = p.techColors && p.techColors[i] ? p.techColors[i] : '#333';
                        const textColor = (t.toLowerCase() === 'javascript' || t.toLowerCase() === 'firebase') ? '#000' : '#fff';
                        return `<span class="inline-block text-xs px-2.5 py-1 rounded-full font-bold mr-1 mb-1 shadow-sm" style="background-color: ${color}; color: ${textColor};">${t}</span>`;
                    }).join('');
                    
                    const isActive = p.isActive !== false; // default true
                    const isFeatured = p.isFeatured === true;
                    const isInProgress = p.isInProgress === true;
                    const hasIssue = p.hasIssue === true;

                    const countryBadge = p.country && p.country !== '' ? `<img src="${p.country}" class="absolute top-3 right-3 w-8 rounded-sm shadow-md z-10 bg-white" alt="Flag">` : '';
                    const statusRibbon = hasIssue
                        ? `<div class="absolute left-0 right-0 bottom-0 bg-red-600 text-white px-3 py-2 text-xs font-black uppercase tracking-wider text-center z-30"><i class="ri-error-warning-fill"></i> Has Current Issue</div>`
                        : (isInProgress ? `<div class="absolute left-0 right-0 bottom-0 bg-orange-500 text-white px-3 py-2 text-xs font-black uppercase tracking-wider text-center z-30"><i class="ri-tools-fill"></i> Under Work</div>` : '');

                    card.innerHTML = `
                        <div class="h-48 overflow-hidden bg-gray-100 relative shrink-0">
                            ${countryBadge}
                            <img src="${p.image}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            ${!isActive ? `<div class="absolute inset-0 bg-gray-900/60 backdrop-blur-[2px] flex items-center justify-center"><span class="bg-gray-800 text-white px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest"><i class="ri-eye-off-line"></i> Hidden</span></div>` : ''}
                            ${isFeatured ? `<div class="absolute top-3 left-3 bg-yellow-400 text-yellow-900 px-3 py-1 rounded-full text-xs font-bold shadow-md"><i class="ri-star-fill"></i> Featured</div>` : ''}
                            ${statusRibbon}
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-between p-4 z-20">
                                <div class="flex gap-2">
                                    ${p.githubLink ? `<a href="${p.githubLink}" target="_blank" class="bg-white hover:bg-gray-200 text-black w-8 h-8 rounded-full flex items-center justify-center shadow-md transition-colors"><i class="ri-github-fill"></i></a>` : ''}
                                    ${p.previewLink ? `<a href="${p.previewLink}" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white w-8 h-8 rounded-full flex items-center justify-center shadow-md transition-colors"><i class="ri-external-link-line"></i></a>` : ''}
                                </div>
                                <div class="flex gap-2">
                                    <button onclick="editProject('${p.id}')" class="bg-indigo-600 hover:bg-indigo-700 text-white w-8 h-8 rounded-full flex items-center justify-center shadow-md transition-colors" title="Edit Project">
                                        <i class="ri-edit-line"></i>
                                    </button>
                                    <button onclick="deleteProject('${p.id}')" class="bg-red-600 hover:bg-red-700 text-white w-8 h-8 rounded-full flex items-center justify-center shadow-md transition-colors" title="Delete Project">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="font-black text-lg text-gray-900 mb-3 truncate" title="${p.title}">${p.title}</h3>
                            <div class="flex flex-wrap mb-4 flex-1 content-start">
                                ${techs}
                            </div>
                            
                            <div class="mt-auto pt-4 border-t border-gray-100 grid grid-cols-2 gap-2">
                                <button onclick="toggleStatus('${p.id}', 'isActive', ${isActive})" class="flex items-center justify-center gap-1.5 py-1.5 rounded-lg text-xs font-bold transition-colors ${isActive ? 'bg-green-50 text-green-700 hover:bg-green-100 border border-green-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 border border-gray-200'}">
                                    <i class="${isActive ? 'ri-eye-line' : 'ri-eye-off-line'}"></i> ${isActive ? 'Active' : 'Hidden'}
                                </button>
                                <button onclick="toggleStatus('${p.id}', 'isFeatured', ${isFeatured})" class="flex items-center justify-center gap-1.5 py-1.5 rounded-lg text-xs font-bold transition-colors ${isFeatured ? 'bg-yellow-50 text-yellow-700 hover:bg-yellow-100 border border-yellow-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 border border-gray-200'}">
                                    <i class="${isFeatured ? 'ri-star-fill' : 'ri-star-line'}"></i> Featured
                                </button>
                                <button onclick="toggleStatus('${p.id}', 'isInProgress', ${isInProgress})" class="flex items-center justify-center gap-1.5 py-1.5 rounded-lg text-xs font-bold transition-colors ${isInProgress ? 'bg-orange-50 text-orange-700 hover:bg-orange-100 border border-orange-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 border border-gray-200'}">
                                    <i class="${isInProgress ? 'ri-tools-fill' : 'ri-tools-line'}"></i> Work
                                </button>
                                <button onclick="toggleStatus('${p.id}', 'hasIssue', ${hasIssue})" class="flex items-center justify-center gap-1.5 py-1.5 rounded-lg text-xs font-bold transition-colors ${hasIssue ? 'bg-red-50 text-red-700 hover:bg-red-100 border border-red-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 border border-gray-200'}">
                                    <i class="${hasIssue ? 'ri-error-warning-fill' : 'ri-error-warning-line'}"></i> Issue
                                </button>
                            </div>
                        </div>
                    `;
                    grid.appendChild(card);
                });
            } catch (err) {
                grid.innerHTML = `<div class="col-span-full text-center py-10 text-red-500 font-bold">Error loading projects</div>`;
            }
        }

        async function deleteProject(id) {
            if (!confirm('Are you sure you want to delete this project?')) return;
            try {
                const res = await fetch('api/projects.php', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id, secret })
                });
                if (res.ok) {
                    loadProjects();
                } else {
                    alert('Error deleting project');
                }
            } catch (err) {
                console.error(err);
                alert('Network error');
            }
        }

        document.getElementById('addProjectForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const form = e.target;
            const projectId = document.getElementById('projectId').value;
            if (gallery.length === 0) {
                alert("Please add at least one project image.");
                return;
            }

            if (selectedTechs.size === 0) {
                alert("Please select at least one technology.");
                return;
            }

            const btn = document.getElementById('submitBtn');
            const status = document.getElementById('statusMsg');
            
            btn.disabled = true;
            btn.innerHTML = '<i class="ri-loader-4-line animate-spin text-xl"></i> Saving...';
            btn.classList.add('opacity-80', 'cursor-not-allowed');
            status.classList.add('hidden');
            
            const formData = new FormData(form);
            // Gallery: kept existing images + new files + final order (first = cover)
            const keep = [];
            const order = [];
            let newIdx = 0;
            gallery.forEach(item => {
                if (item.type === 'existing') {
                    keep.push(item.src);
                    order.push(item.src);
                } else {
                    formData.append('images[]', item.file);
                    order.push('__new__:' + newIdx++);
                }
            });
            formData.append('keepImages', JSON.stringify(keep));
            formData.append('imageOrder', JSON.stringify(order));

            try {
                // Artificial delay to show the loading animation for better UX
                await new Promise(resolve => setTimeout(resolve, 800));
                
                const res = await fetch('api/projects.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await res.json();
                
                if (res.ok) {
                    status.innerHTML = `<i class="ri-checkbox-circle-fill"></i> Project ${projectId ? 'updated' : 'added'} successfully!`;
                    status.className = 'rounded-xl p-4 text-sm font-bold text-center bg-green-50 text-green-700 mb-4 block';
                    
                    setTimeout(() => {
                        form.reset();
                        selectedTechs.clear();
                        renderTechSelector();
                        setGallery([]);
                        closeModal();
                        loadProjects();
                        status.classList.add('hidden');
                    }, 600);
                } else {
                    status.textContent = data.error || 'Error saving project';
                    status.className = 'rounded-xl p-4 text-sm font-bold text-center bg-red-50 text-red-700 mb-4 block';
                }
            } catch (err) {
                status.textContent = 'Network error occurred';
                status.className = 'rounded-xl p-4 text-sm font-bold text-center bg-red-50 text-red-700 mb-4 block';
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="ri-save-3-line"></i> Save Project';
                btn.classList.remove('opacity-80', 'cursor-not-allowed');
            }
        });

        // ================= Tabs =================
        let currentTab = 'projects';
        function switchTab(tab) {
            currentTab = tab;
            document.getElementById('projectsView').classList.toggle('hidden', tab !== 'projects');
            document.getElementById('testimonialsView').classList.toggle('hidden', tab !== 'testimonials');
            document.getElementById('newProjectBtn').classList.toggle('hidden', tab !== 'projects');
            document.getElementById('pageTitle').textContent = tab === 'projects' ? 'Manage Projects' : 'Manage Testimonials';

            document.querySelectorAll('.tab-link').forEach(link => {
                const active = link.dataset.tab === tab;
                link.classList.toggle('bg-blue-600', active);
                link.classList.toggle('text-white', active);
                link.classList.toggle('text-gray-400', !active && link.tagName === 'A');
                link.classList.toggle('text-gray-500', !active && link.tagName === 'BUTTON');
            });

            if (tab === 'testimonials') loadTestimonials();
        }

        // ================= Testimonials =================
        let allTestimonials = [];
        let pendingFiles = [];
        const tInput = document.getElementById('tImages');
        const tDrop = document.getElementById('tDropZone');
        const tPreviews = document.getElementById('tPreviews');

        function setPendingFiles(fileList) {
            pendingFiles = Array.from(fileList).filter(f => f.type.startsWith('image/'));
            renderPendingPreviews();
        }

        function renderPendingPreviews() {
            tPreviews.innerHTML = '';
            tPreviews.classList.toggle('hidden', pendingFiles.length === 0);
            pendingFiles.forEach((file, idx) => {
                const wrap = document.createElement('div');
                wrap.className = 'relative aspect-square rounded-xl overflow-hidden border border-gray-200 bg-gray-100';
                const img = document.createElement('img');
                img.className = 'w-full h-full object-cover';
                img.src = URL.createObjectURL(file);
                img.onload = () => URL.revokeObjectURL(img.src);
                const rm = document.createElement('button');
                rm.type = 'button';
                rm.className = 'absolute top-1 right-1 bg-red-600 hover:bg-red-700 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm shadow';
                rm.innerHTML = '<i class="ri-close-line"></i>';
                rm.onclick = (e) => { e.stopPropagation(); pendingFiles.splice(idx, 1); renderPendingPreviews(); };
                wrap.append(img, rm);
                tPreviews.appendChild(wrap);
            });
        }

        tInput.addEventListener('change', () => setPendingFiles(tInput.files));
        ['dragenter', 'dragover'].forEach(ev => tDrop.addEventListener(ev, e => {
            e.preventDefault();
            tDrop.classList.add('border-blue-500', 'bg-blue-50');
        }));
        ['dragleave', 'drop'].forEach(ev => tDrop.addEventListener(ev, e => {
            e.preventDefault();
            tDrop.classList.remove('border-blue-500', 'bg-blue-50');
        }));
        tDrop.addEventListener('drop', e => setPendingFiles(e.dataTransfer.files));

        function showTStatus(msg, ok) {
            const s = document.getElementById('tStatus');
            s.innerHTML = msg;
            s.className = `rounded-xl p-3 text-sm font-bold text-center ${ok ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700'}`;
        }

        document.getElementById('testimonialForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            if (pendingFiles.length === 0) {
                showTStatus('Please choose at least one image.', false);
                return;
            }
            const btn = document.getElementById('tSubmitBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="ri-loader-4-line animate-spin"></i> Uploading...';

            const fd = new FormData();
            fd.append('secret', secret);
            fd.append('clientName', e.target.elements['clientName'].value);
            pendingFiles.forEach(f => fd.append('images[]', f));

            try {
                const res = await fetch('api/testimonials.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (res.ok) {
                    let msg = `<i class="ri-checkbox-circle-fill"></i> ${data.added.length} image(s) uploaded!`;
                    if (data.errors && data.errors.length) msg += `<br><span class="font-medium text-orange-600">Skipped: ${data.errors.join(', ')}</span>`;
                    showTStatus(msg, true);
                    e.target.reset();
                    pendingFiles = [];
                    renderPendingPreviews();
                    loadTestimonials();
                } else {
                    showTStatus(data.error || 'Upload failed', false);
                }
            } catch (err) {
                showTStatus('Network error occurred', false);
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="ri-upload-2-line"></i> Upload';
            }
        });

        async function loadTestimonials() {
            const grid = document.getElementById('testimonialsGrid');
            grid.innerHTML = `<div class="col-span-full text-center py-10 text-gray-400"><i class="ri-loader-4-line animate-spin text-3xl"></i></div>`;
            try {
                const res = await fetch('api/testimonials.php');
                allTestimonials = await res.json();
                grid.innerHTML = '';
                if (allTestimonials.length === 0) {
                    grid.innerHTML = `<div class="col-span-full text-center py-16 text-gray-500 font-medium bg-white rounded-2xl border border-dashed border-gray-300">No testimonials yet. Upload your first one above!</div>`;
                    return;
                }
                allTestimonials.forEach(t => {
                    const active = t.isActive !== false;
                    const card = document.createElement('div');
                    card.className = 'bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all group flex flex-col';
                    card.innerHTML = `
                        <div class="relative h-56 bg-gray-100 overflow-hidden">
                            <a href="${t.image}" target="_blank"><img src="${t.image}" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500"></a>
                            ${!active ? `<div class="absolute inset-0 bg-gray-900/60 flex items-center justify-center pointer-events-none"><span class="bg-gray-800 text-white px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest"><i class="ri-eye-off-line"></i> Hidden</span></div>` : ''}
                        </div>
                        <div class="p-3 flex items-center justify-between gap-2">
                            <span class="text-sm font-bold text-gray-700 truncate"></span>
                            <div class="flex gap-2 shrink-0">
                                <button onclick="toggleTestimonial('${t.id}', ${!active})" title="${active ? 'Hide' : 'Show'}" class="w-8 h-8 rounded-full flex items-center justify-center transition-colors ${active ? 'bg-green-50 text-green-700 hover:bg-green-100' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'}">
                                    <i class="${active ? 'ri-eye-line' : 'ri-eye-off-line'}"></i>
                                </button>
                                <button onclick="deleteTestimonial('${t.id}')" title="Delete" class="w-8 h-8 rounded-full flex items-center justify-center bg-red-50 text-red-600 hover:bg-red-100 transition-colors">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </div>
                        </div>`;
                    // set name via textContent to avoid HTML injection
                    card.querySelector('span.truncate').textContent = t.clientName || 'Client';
                    grid.appendChild(card);
                });
            } catch (err) {
                grid.innerHTML = `<div class="col-span-full text-center py-10 text-red-500 font-bold">Error loading testimonials</div>`;
            }
        }

        async function toggleTestimonial(id, isActive) {
            const res = await fetch('api/testimonials.php', {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ secret, id, isActive })
            });
            if (res.ok) loadTestimonials(); else alert('Error updating testimonial');
        }

        async function deleteTestimonial(id) {
            if (!confirm('Delete this testimonial image permanently?')) return;
            const res = await fetch('api/testimonials.php', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ secret, id })
            });
            if (res.ok) loadTestimonials(); else alert('Error deleting testimonial');
        }

        // Init
        loadProjects();
    </script>
<?php endif; ?>
</body>
</html>
