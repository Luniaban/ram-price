# PRODUCT REQUIREMENTS DOCUMENT (PRD)
# RAM PRICE INTELLIGENCE
### Machine Learning Portfolio Website

**Version:** 1.0  
**Project Type:** Public Machine Learning Portfolio  
**Development Platform:** Google Antigravity  
**Backend:** Laravel  
**Machine Learning:** Python + FastAPI  
**Database:** Optional  
**Deployment Target:** Production Hosting / VPS

---

# 1. PROJECT OVERVIEW

## 1.1 Project Description

RAM Price Intelligence is a Machine Learning portfolio website designed to demonstrate an intelligent RAM price prediction system.

The website transforms an existing Python Machine Learning project into a professional, interactive, and publicly accessible web application.

Visitors can explore the project, understand the Machine Learning workflow, examine dataset information, view model evaluation results, analyze RAM pricing data, and test price predictions directly through the website.

## 1.2 Main Objectives

1. Transform the existing Machine Learning project into a Laravel website.
2. Preserve and integrate the existing trained ML model.
3. Provide an interactive RAM price prediction feature.
4. Present dataset analysis and model evaluation.
5. Create a professional portfolio presentation.
6. Make the website accessible online without requiring authentication.

## 1.3 Target Audience

- University lecturers.
- Academic evaluators.
- Students.
- Machine Learning enthusiasts.
- Technology professionals.
- General website visitors.

---

# 2. PROJECT CONCEPT

The application must function as a portfolio website, NOT an administrative application.

STRICT REQUIREMENTS:

- No login.
- No registration.
- No user accounts.
- No admin dashboard.
- No user management.
- No mandatory authentication.
- No private prediction history.

All public pages must be accessible directly.

The prediction feature must be available to visitors without requiring an account.

---

# 3. TECHNOLOGY STACK

## Frontend
- Laravel Blade.
- Tailwind CSS.
- JavaScript.
- Chart.js.
- Responsive design.

## Backend
- Laravel.
- PHP.
- Laravel HTTP Client.

## Machine Learning
- Python.
- FastAPI.
- Scikit-learn.
- Existing trained model.

## Data
- Existing CSV datasets.
- Existing preprocessing pipeline.
- MySQL only if additional persistent data storage is necessary.

---

# 4. SYSTEM ARCHITECTURE

The system consists of two main services.

## 4.1 Laravel Application

Responsibilities:
- Render all website pages.
- Manage website navigation.
- Display dataset information.
- Display charts and analytics.
- Validate prediction inputs.
- Communicate with the Python API.
- Display prediction results.

## 4.2 Python FastAPI Service

Responsibilities:
- Load the existing trained ML model.
- Load original preprocessing components.
- Process prediction requests.
- Execute model inference.
- Return prediction results in JSON.
- Provide API health status.

## 4.3 Prediction Workflow

1. Visitor opens the prediction page.
2. Visitor enters RAM specifications.
3. Laravel validates the submitted data.
4. Laravel sends a request to FastAPI.
5. FastAPI processes the input using the original preprocessing pipeline.
6. The existing ML model generates a prediction.
7. FastAPI returns the predicted price.
8. Laravel displays the result.

IMPORTANT: The original model input features, data types, feature ordering, and preprocessing must be discovered by inspecting the existing project. Never invent them.

---

# 5. WEBSITE STRUCTURE

The website must contain seven main pages.

## 5.1 HOME PAGE

Route: `/`

Purpose:
Introduce the project and create a strong first impression.

Sections:

1. Navigation bar.
2. Hero section.
3. Project introduction.
4. Project statistics.
5. Machine Learning overview.
6. Feature highlights.
7. Technology stack.
8. Prediction preview.
9. Call-to-action.
10. Footer.

Hero headline:

"Understand RAM Prices. Predict with Intelligence."

Hero description:

"An intelligent machine learning platform designed to analyze RAM market data and estimate prices based on hardware specifications."

Buttons:
- Explore Project
- Try Prediction

## 5.2 ABOUT PROJECT

Route: `/about`

Content:
- Project background.
- Problem statement.
- Project objectives.
- Research motivation.
- Machine Learning methodology.
- System workflow.
- Technology stack.

## 5.3 RAM PRICE PREDICTION

Route: `/prediction`

This is the main interactive feature.

Features:
- RAM specification input form.
- Input validation.
- Predict button.
- Loading animation.
- Prediction result card.
- Error notification.
- Reset button.

Prediction result:
- Submitted specifications.
- Estimated RAM price.
- Currency.
- Model-generated result explanation.
- Prediction disclaimer.

No login is required.

## 5.4 MARKET ANALYSIS

Route: `/analysis`

Features:
- RAM price distribution.
- Price comparison by capacity.
- DDR generation comparison.
- Minimum price.
- Maximum price.
- Average price.
- Interactive charts.
- Dataset insights.

Only use actual information from the existing datasets.

Do not claim real-time market prices unless a real-time data source exists.

## 5.5 DATASET

Route: `/dataset`

Content:
- Dataset description.
- Dataset source.
- Total records.
- Number of features.
- Feature descriptions.
- Data preview.
- Data cleaning explanation.
- Preprocessing methodology.

Dataset statistics must be calculated from the actual dataset.

## 5.6 MODEL PERFORMANCE

Route: `/model`

Content:
- Model information.
- Algorithm used.
- MAE.
- MSE.
- RMSE.
- R² Score.
- Actual vs Predicted chart.
- Feature importance if supported.

All evaluation metrics must reflect actual model evaluation results.

Never fabricate performance numbers.

## 5.7 DOCUMENTATION

Route: `/documentation`

Content:
- Data collection.
- Data cleaning.
- Exploratory Data Analysis.
- Feature engineering.
- Model training.
- Model evaluation.
- Model deployment.
- System architecture.

---

# 6. UI/UX DESIGN REQUIREMENTS

## 6.1 Design Direction

Create a premium, modern, minimal, and professional Machine Learning portfolio.

The website should resemble a technology project showcase rather than an admin dashboard.

## 6.2 Color Palette

Primary Dark Teal: #062A2C  
Secondary Teal: #257D7D  
White: #FFFFFF  
Background: #F3F6F6  
Text: #182B2C  
Muted Text: #718181

## 6.3 Typography

Use modern and readable typography.

Recommended:
- Inter.
- Plus Jakarta Sans.
- Manrope.

## 6.4 Layout

- Modern navigation bar.
- Spacious hero section.
- Clean content sections.
- Elegant cards.
- Interactive charts.
- Consistent typography.
- Smooth transitions.
- Responsive mobile layout.

## 6.5 Navigation

Main navigation:

- Home
- About
- Prediction
- Analysis
- Dataset
- Model

Provide a prominent "Try Prediction" button.

---

# 7. API SPECIFICATION

Create a Python FastAPI service.

Endpoints:

GET `/health`

Purpose:
Check whether the Machine Learning service is running.

POST `/predict`

Purpose:
Execute the original Machine Learning model.

The exact request schema must be based on the original model's expected input.

The response should contain:
- success status.
- predicted price.
- currency when known.
- optional prediction metadata.

Use structured JSON responses.

Implement:
- Input validation.
- Exception handling.
- Request timeout.
- API authentication between services where appropriate.
- Rate limiting.
- Logging.

Do not expose internal model files through public routes.

---

# 8. DATA MANAGEMENT

Use the original project datasets as the primary data source.

Potential existing files:
- ram_clean.csv
- ram_pricing_intelligence_2026.csv

Before implementation:

1. Inspect all CSV files.
2. Identify their columns.
3. Determine which dataset is used for model training.
4. Determine which dataset supports analytics.
5. Validate data quality.
6. Calculate actual dataset statistics.

Avoid unnecessary duplication of datasets.

Do not create fake market statistics.

---

# 9. PROJECT DIRECTORY STRUCTURE

Recommended final structure:

ram-price-intelligence/

    laravel-app/
        app/
            Http/
                Controllers/
            Services/
                MLService.php

        resources/
            views/
                layouts/
                home/
                about/
                prediction/
                analysis/
                dataset/
                model/
                documentation/

        routes/
            web.php

        public/

    ml-service/
        main.py
        ram_model.pkl
        ram_utils.py
        requirements.txt

    docs/
        PRD.md
        API-DOCUMENTATION.md
        DEPLOYMENT.md

    README.md

Adjust the structure according to the actual existing project.

Do not move or delete original ML files without checking their dependencies.

---

# 10. SECURITY REQUIREMENTS

Although the website is publicly accessible, security is mandatory.

- Validate all prediction inputs.
- Apply API rate limiting.
- Use request timeouts.
- Protect internal API endpoints.
- Use environment variables for secrets.
- Use HTTPS in production.
- Never expose model files or private server configuration.
- Handle malformed requests safely.
- Prevent arbitrary file uploads.
- Limit prediction request frequency.

No user authentication system is needed.

---

# 11. PERFORMANCE REQUIREMENTS

- Optimize frontend assets.
- Avoid unnecessary API requests.
- Load charts efficiently.
- Avoid loading large datasets directly into the browser.
- Reuse the loaded ML model rather than loading it for every prediction.
- Implement appropriate API timeouts.
- Provide clear loading and error states.

---

# 12. DEPLOYMENT REQUIREMENTS

The application must be production-ready.

Laravel requirements:
- Supported PHP version.
- Composer dependencies.
- Production environment configuration.
- Web server configuration.
- HTTPS.

Python requirements:
- Supported Python version.
- FastAPI dependencies.
- Existing ML model.
- Existing preprocessing dependencies.
- Persistent application process.

Deployment must support two possible architectures:

Option A:
Laravel and Python FastAPI run on one VPS.

Option B:
Laravel and Python FastAPI run on separate hosting services.

Choose the deployment architecture based on actual hosting capabilities.

Prepare:
- `.env.example`.
- Production configuration.
- Deployment guide.
- Service startup instructions.
- API connection configuration.
- Troubleshooting documentation.

---

# 13. DEVELOPMENT ROADMAP

## Phase 1: Existing ML Project Analysis

Inspect:
- All Python files.
- Existing model.
- Preprocessing functions.
- Dataset structure.
- Model evaluation.
- Original application workflow.

Deliverable:
Technical analysis documentation.

## Phase 2: Python FastAPI Development

Build:
- FastAPI application.
- Model loading.
- Prediction endpoint.
- Health endpoint.
- Error handling.

Deliverable:
A working ML API.

## Phase 3: Laravel Initialization

Build:
- Fresh Laravel project.
- Routing.
- Layout.
- Tailwind CSS.
- Shared components.

Deliverable:
A working Laravel foundation.

## Phase 4: Portfolio Frontend

Build all seven pages.

Deliverable:
Complete responsive portfolio interface.

## Phase 5: ML Integration

Connect Laravel with FastAPI.

Test:
- Valid inputs.
- Invalid inputs.
- Prediction results.
- API unavailable.
- Timeout handling.

Deliverable:
Working public prediction feature.

## Phase 6: Data Visualization

Implement:
- Market analytics.
- Dataset statistics.
- Model performance charts.

Deliverable:
Functional visualizations using real data.

## Phase 7: Testing

Test:
- All website routes.
- Mobile responsiveness.
- Prediction workflow.
- API security.
- Error handling.
- Production configuration.

Deliverable:
Test report.

## Phase 8: Deployment

Prepare and deploy the application.

Deliverable:
Publicly accessible RAM Price Intelligence website.

---

# 14. ACCEPTANCE CRITERIA

The project is complete when:

- [ ] Website opens successfully.
- [ ] All seven pages work.
- [ ] No login or registration exists.
- [ ] Navigation works correctly.
- [ ] Original ML model is preserved.
- [ ] FastAPI loads the original model.
- [ ] Laravel communicates with FastAPI.
- [ ] Visitors can predict RAM prices.
- [ ] Prediction results are displayed correctly.
- [ ] Dataset information uses real data.
- [ ] Analytics charts work.
- [ ] Model metrics reflect actual evaluation.
- [ ] Responsive design works.
- [ ] API errors are handled properly.
- [ ] Security measures are implemented.
- [ ] Website is ready for production hosting.

---

# 15. FINAL INSTRUCTIONS FOR AI DEVELOPER

Act as a professional software engineering team.

Do not immediately generate the entire application.

Start by inspecting the existing Machine Learning project and understanding its complete architecture.

Follow the development roadmap sequentially.

After each phase:
1. Explain what was completed.
2. List created files.
3. List modified files.
4. Run relevant tests.
5. Report any errors.
6. Fix errors before continuing.

Do not replace the existing model.

Do not fabricate datasets, metrics, or predictions.

Do not create unnecessary administrative features.

Do not create login, registration, or user accounts.

The final deliverable must be a fully functional, publicly accessible, professional Machine Learning portfolio website built with Laravel and integrated with the original Python Machine Learning model.

**Final project goal: RAM Price Intelligence – A Professional Interactive Machine Learning Portfolio Website.**