<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Builder</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .resume-builder-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
        }

        .progress-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
        }

        .progress-bar::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e0e0e0;
            z-index: 0;
        }

        .progress-step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
            transition: all 0.3s;
        }

        .progress-step.active .step-circle {
            background: #4CAF50;
            color: white;
            border-color: #4CAF50;
        }

        .progress-step.completed .step-circle {
            background: #2196F3;
            color: white;
            border-color: #2196F3;
        }

        .step-label {
            font-size: 14px;
            color: #666;
        }

        .form-section {
            display: none;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-section.active {
            display: block;
        }

        .section-title {
            font-size: 28px;
            margin-bottom: 10px;
            color: #333;
        }

        .section-subtitle {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="date"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #4CAF50;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .repeater-section {
            border: 1px solid #e0e0e0;
            padding: 20px;
            border-radius: 4px;
            margin-bottom: 20px;
            position: relative;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #4CAF50;
            color: white;
        }

        .btn-primary:hover {
            background: #45a049;
        }

        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }

        .btn-secondary:hover {
            background: #d0d0d0;
        }

        .btn-add {
            background: #2196F3;
            color: white;
            margin-top: 10px;
        }

        .btn-remove {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #f44336;
            color: white;
            padding: 5px 15px;
            font-size: 14px;
        }

        .navigation-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .resume-preview {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }

        .preview-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            position: relative;
        }

        .preview-profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 15px;
            display: block;
            border: 3px solid #333;
        }

        .preview-name {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .preview-contact {
            color: #666;
            font-size: 14px;
        }

        .preview-section {
            margin-bottom: 30px;
        }

        .preview-section-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }

        .preview-item {
            margin-bottom: 15px;
        }

        .preview-item-title {
            font-weight: bold;
            font-size: 16px;
        }

        .preview-item-subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .hide {
            display: none;
        }

        @media print {
            body {
                background: #fff;
            }
            .resume-preview {
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <div class="resume-builder-container">
        <!-- Progress Bar -->
        <div class="progress-bar">
            <div class="progress-step active" data-step="1">
                <div class="step-circle">1</div>
                <div class="step-label">Personal Info</div>
            </div>
            <div class="progress-step" data-step="2">
                <div class="step-circle">2</div>
                <div class="step-label">Experience</div>
            </div>
            <div class="progress-step" data-step="3">
                <div class="step-circle">3</div>
                <div class="step-label">Education</div>
            </div>
            <div class="progress-step" data-step="4">
                <div class="step-circle">4</div>
                <div class="step-label">Skills</div>
            </div>
            <div class="progress-step" data-step="5">
                <div class="step-circle">5</div>
                <div class="step-label">Preview</div>
            </div>
        </div>

        <form id="resume-builder-form">
            <!-- Step 1: Personal Information -->
            <div class="form-section active" data-section="1">
                <h2 class="section-title">Personal Information</h2>
                <p class="section-subtitle">Let's start with your basic information</p>

                <div class="form-row">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Professional Title *</label>
                    <input type="text" name="job_title" placeholder="e.g., Software Developer, Marketing Manager">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Phone *</label>
                        <input type="tel" name="phone" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" placeholder="City, State">
                </div>

                <div class="form-group">
                    <label>LinkedIn Profile</label>
                    <input type="text" name="linkedin">
                </div>

                <div class="form-group">
                    <label>Professional Summary</label>
                    <textarea name="summary" placeholder="Brief overview of your professional background and goals"></textarea>
                </div>

                <div class="form-group">
                    <label>Profile Image</label>
                    <input type="file" name="profile_image" accept="image/*" id="profile-image-input">
                </div>

                <div class="navigation-buttons">
                    <button type="button" class="btn btn-secondary" disabled>Previous</button>
                    <button type="button" class="btn btn-primary" onclick="nextStep()">Next</button>
                </div>
            </div>

            <!-- Step 2: Work Experience -->
            <div class="form-section" data-section="2">
                <h2 class="section-title">Work Experience</h2>
                <p class="section-subtitle">Add your work history</p>

                <div id="experience-container">
                    <div class="repeater-section">
                        <div class="form-group">
                            <label>Job Title *</label>
                            <input type="text" name="experience[0][title]" required>
                        </div>

                        <div class="form-group">
                            <label>Company *</label>
                            <input type="text" name="experience[0][company]" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Start Date</label>
                                <input type="date" name="experience[0][start_date]">
                            </div>
                            <div class="form-group">
                                <label>End Date</label>
                                <input type="date" name="experience[0][end_date]">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="experience[0][description]" placeholder="Describe your responsibilities and achievements"></textarea>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-add" onclick="addExperience()">+ Add Another Experience</button>

                <div class="navigation-buttons">
                    <button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>
                    <button type="button" class="btn btn-primary" onclick="nextStep()">Next</button>
                </div>
            </div>

            <!-- Step 3: Education -->
            <div class="form-section" data-section="3">
                <h2 class="section-title">Education</h2>
                <p class="section-subtitle">Add your educational background</p>

                <div id="education-container">
                    <div class="repeater-section">
                        <div class="form-group">
                            <label>Degree *</label>
                            <input type="text" name="education[0][degree]" placeholder="e.g., Bachelor of Science">
                        </div>

                        <div class="form-group">
                            <label>School/University *</label>
                            <input type="text" name="education[0][school]">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Start Date</label>
                                <input type="date" name="education[0][start_date]">
                            </div>
                            <div class="form-group">
                                <label>End Date</label>
                                <input type="date" name="education[0][end_date]">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="education[0][description]" placeholder="Major, achievements, activities"></textarea>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-add" onclick="addEducation()">+ Add Another Education</button>

                <div class="navigation-buttons">
                    <button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>
                    <button type="button" class="btn btn-primary" onclick="nextStep()">Next</button>
                </div>
            </div>

            <!-- Step 4: Skills -->
            <div class="form-section" data-section="4">
                <h2 class="section-title">Skills</h2>
                <p class="section-subtitle">Add your professional skills</p>

                <div id="skills-container">
                    <div class="form-group">
                        <label>Skill 1</label>
                        <input type="text" name="skills[]" placeholder="e.g., JavaScript, Project Management">
                    </div>
                </div>

                <button type="button" class="btn btn-add" onclick="addSkill()">+ Add Another Skill</button>

                <div class="navigation-buttons">
                    <button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>
                    <button type="button" class="btn btn-primary" onclick="nextStep()">Preview Resume</button>
                </div>
            </div>

            <!-- Step 5: Preview -->
            <div class="form-section" data-section="5">
                <h2 class="section-title">Resume Preview</h2>
                <p class="section-subtitle">Review your resume before downloading</p>

                <div class="resume-preview" id="resume-preview">
                    <!-- Preview will be generated here -->
                </div>

                <div class="navigation-buttons">
                    <button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>
                    <button type="button" class="btn btn-primary" onclick="downloadResume()">Download PDF</button>
                </div>
            </div>
        </form>
    </div>

    <!-- PDF Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        let currentStep = 1;
        let experienceCount = 1;
        let educationCount = 1;
        let skillCount = 1;

        function nextStep() {
            const currentSection = document.querySelector(`.form-section[data-section="${currentStep}"]`);
            const inputs = currentSection.querySelectorAll('input[required], textarea[required]');
            let isValid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.style.borderColor = '#f44336';
                    isValid = false;
                } else {
                    input.style.borderColor = '#ddd';
                }
            });

            if (!isValid) {
                alert('Please fill in all required fields');
                return;
            }

            document.querySelector(`.form-section[data-section="${currentStep}"]`).classList.remove('active');
            document.querySelector(`.progress-step[data-step="${currentStep}"]`).classList.add('completed');
            currentStep++;
            document.querySelector(`.form-section[data-section="${currentStep}"]`).classList.add('active');
            document.querySelector(`.progress-step[data-step="${currentStep}"]`).classList.add('active');

            if (currentStep === 5) {
                generatePreview();
            }

            window.scrollTo(0, 0);
        }

        function prevStep() {
            document.querySelector(`.form-section[data-section="${currentStep}"]`).classList.remove('active');
            document.querySelector(`.progress-step[data-step="${currentStep}"]`).classList.remove('active');
            currentStep--;
            document.querySelector(`.form-section[data-section="${currentStep}"]`).classList.add('active');
            document.querySelector(`.progress-step[data-step="${currentStep}"]`).classList.remove('completed');
            window.scrollTo(0, 0);
        }

        function addExperience() {
            const container = document.getElementById('experience-container');
            const newExp = document.createElement('div');
            newExp.className = 'repeater-section';
            newExp.innerHTML = `
                <button type="button" class="btn btn-remove" onclick="this.parentElement.remove()">Remove</button>
                <div class="form-group">
                    <label>Job Title *</label>
                    <input type="text" name="experience[${experienceCount}][title]" required>
                </div>
                <div class="form-group">
                    <label>Company *</label>
                    <input type="text" name="experience[${experienceCount}][company]" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="experience[${experienceCount}][start_date]">
                    </div>
                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" name="experience[${experienceCount}][end_date]">
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="experience[${experienceCount}][description]"></textarea>
                </div>
            `;
            container.appendChild(newExp);
            experienceCount++;
        }

        function addEducation() {
            const container = document.getElementById('education-container');
            const newEdu = document.createElement('div');
            newEdu.className = 'repeater-section';
            newEdu.innerHTML = `
                <button type="button" class="btn btn-remove" onclick="this.parentElement.remove()">Remove</button>
                <div class="form-group">
                    <label>Degree *</label>
                    <input type="text" name="education[${educationCount}][degree]">
                </div>
                <div class="form-group">
                    <label>School/University *</label>
                    <input type="text" name="education[${educationCount}][school]">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="education[${educationCount}][start_date]">
                    </div>
                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" name="education[${educationCount}][end_date]">
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="education[${educationCount}][description]"></textarea>
                </div>
            `;
            container.appendChild(newEdu);
            educationCount++;
        }

        function addSkill() {
            const container = document.getElementById('skills-container');
            const newSkill = document.createElement('div');
            newSkill.className = 'form-group';
            newSkill.innerHTML = `
                <label>Skill ${skillCount + 1}</label>
                <input type="text" name="skills[]">
            `;
            container.appendChild(newSkill);
            skillCount++;
        }

        function generatePreview() {
            const form = document.getElementById('resume-builder-form');
            const formData = new FormData(form);
            const preview = document.getElementById('resume-preview');

            const firstName = formData.get('first_name');
            const lastName = formData.get('last_name');
            const jobTitle = formData.get('job_title');
            const email = formData.get('email');
            const phone = formData.get('phone');
            const location = formData.get('location');
            const summary = formData.get('summary');
            
            // Get profile image
            const imageInput = document.getElementById('profile-image-input');
            let profileImageHTML = '';
            
            if (imageInput.files && imageInput.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    profileImageHTML = `<img src="${e.target.result}" class="preview-profile-image" alt="Profile">`;
                    renderPreview();
                };
                reader.readAsDataURL(imageInput.files[0]);
            } else {
                renderPreview();
            }
            
            function renderPreview() {
                let html = `
                    <div class="preview-header">
                        ${profileImageHTML}
                        <div class="preview-name">${firstName} ${lastName}</div>
                        <div class="preview-contact">
                            ${jobTitle} | ${email} | ${phone} ${location ? '| ' + location : ''}
                        </div>
                    </div>
                `;

                if (summary) {
                    html += `
                        <div class="preview-section">
                            <div class="preview-section-title">Professional Summary</div>
                            <p>${summary}</p>
                        </div>
                    `;
                }

                // Experience
                html += '<div class="preview-section"><div class="preview-section-title">Work Experience</div>';
                for (let i = 0; i < experienceCount; i++) {
                    const title = formData.get(`experience[${i}][title]`);
                    const company = formData.get(`experience[${i}][company]`);
                    const desc = formData.get(`experience[${i}][description]`);
                    if (title && company) {
                        html += `
                            <div class="preview-item">
                                <div class="preview-item-title">${title}</div>
                                <div class="preview-item-subtitle">${company}</div>
                                ${desc ? '<p>' + desc + '</p>' : ''}
                            </div>
                        `;
                    }
                }
                html += '</div>';

                // Education
                html += '<div class="preview-section"><div class="preview-section-title">Education</div>';
                for (let i = 0; i < educationCount; i++) {
                    const degree = formData.get(`education[${i}][degree]`);
                    const school = formData.get(`education[${i}][school]`);
                    if (degree && school) {
                        html += `
                            <div class="preview-item">
                                <div class="preview-item-title">${degree}</div>
                                <div class="preview-item-subtitle">${school}</div>
                            </div>
                        `;
                    }
                }
                html += '</div>';

                // Skills
                const skills = formData.getAll('skills[]').filter(s => s.trim());
                if (skills.length > 0) {
                    html += `
                        <div class="preview-section">
                            <div class="preview-section-title">Skills</div>
                            <p>${skills.join(' • ')}</p>
                        </div>
                    `;
                }

                preview.innerHTML = html;
            }
        }

        function downloadResume() {
            const preview = document.getElementById('resume-preview');

            if (!preview || preview.innerHTML.trim() === '') {
                alert('Please generate the resume preview first.');
                return;
            }

            html2canvas(preview, {
                scale: 2,
                useCORS: true,
                backgroundColor: '#ffffff',
                allowTaint: true,
                foreignObjectRendering: false,
                logging: false,
                onclone: function(clonedDoc) {
                    const links = clonedDoc.querySelectorAll('link[rel="stylesheet"]');
                    links.forEach(link => {
                        if (!link.href.includes('cdnjs.cloudflare.com')) {
                            link.remove();
                        }
                    });
                }
            }).then(canvas => {
                const pdf = new window.jspdf.jsPDF('p', 'mm', 'a4');
                const pageWidth = pdf.internal.pageSize.getWidth();
                const pageHeight = pdf.internal.pageSize.getHeight();
                const imgData = canvas.toDataURL('image/jpeg', 1.0);
                const imgWidth = pageWidth;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;

                let heightLeft = imgHeight;
                let position = 0;

                pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;

                while (heightLeft > 0) {
                    position = heightLeft - imgHeight;
                    pdf.addPage();
                    pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;
                }

                pdf.save('Resume.pdf');
            }).catch(err => {
                console.error(err);
                alert('Failed to generate PDF. Check console.');
            });
        }
    </script>
</body>
</html>