## ⚙️ Project Setup Instructions - testingg duluuuuu

### 🧩 Requirements
- **PHP Version:** 8.1 only  
- **Laravel Version:** 8 only  

---

### 🌿 Branch Workflow

Follow these steps every time you start new work:

1. **Always create a new branch** for your task.  
2. **Before creating a new branch:**
   - Pull the latest updates from the `main` branch:
     ```bash
     git checkout main
     git pull origin main
     ```
   - Then create your new branch from the updated main:
     ```bash
     git checkout -b feature/your-task-name
     ```
3. **Push your code** to the branch you created:
   ```bash
   git push origin feature/your-task-name
🚫 Do not push directly to the main branch.

✅ Example Workflow
bash
Copy code
# Step 1: Update your local main
git checkout main
git pull origin main

# Step 2: Create a new branch
git checkout -b feature/add-login-page

# Step 3: Work on your code
# (make your commits)

# Step 4: Push your branch
git push origin feature/add-login-page
🤝 Contributing Guidelines
To keep our project consistent and clean:

Use clear and descriptive branch names — e.g. feature/add-login, fix/update-validation.

Write meaningful commit messages — e.g. Fix: validation for email field.

Create a Pull Request (PR) once your feature or fix is complete.

Wait for code review and approval before merging.

Ensure your code passes all tests and lint checks before pushing.

⚠️ Troubleshooting
If you cannot run the project using:

bash
Copy code
php artisan serve
Please try the following commands to rebuild dependencies and then run again:

bash
Copy code
composer update
php artisan serve
