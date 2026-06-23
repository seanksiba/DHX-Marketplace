<?php
$body_class = 'page-auth';
$page_title = 'My DHX Account | Diski Heritage Exchange';

// Load structural nav dependencies
$hide_navbar = false;
$hide_footer = false;
include 'includes/header.php';
?>

<main class="auth-page-wrapper">
    <div class="form-container">
        <h1 class="form-title" id="authTitle">MY DHX ACCOUNT</h1>

        <div class="auth-content-flow">
            <button type="button" class="btn-oauth">
                <span class="oauth-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l3.66-2.85z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.85c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                </span>
                <span>CONTINUE WITH GOOGLE</span>
            </button>
            <button type="button" class="btn-oauth">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.97 4.17c.66-.81 1.11-1.93.99-3.06-.96.04-2.13.64-2.82 1.45-.6.7-1.13 1.84-1.01 2.94 1.07.08 2.18-.52 2.84-1.33z"/></svg>
                <span>CONTINUE WITH APPLE</span>
            </button>
        </div>

        <div class="auth-divider">OR</div>

        <form action="process_auth.php" method="POST" id="authForm" class="email-form-group">
            <h2 id="authSubheading">CONTINUE WITH YOUR EMAIL ADDRESS</h2>
            <p id="authDescriptor">Sign in with your email and password or create a profile if you are new.</p>
            <input type="email" name="user_email" id="userEmail" class="input-email" placeholder="Email address" required>
            <input type="password" name="password" id="password" class="input-email" placeholder="Password" required>
            <button type="submit" id="submitBtn" class="btn-continue">CONTINUE</button>
        </form>

        <div class="auth-toggle">
            <span id="toggleText">Don't have an account?</span>
            <button type="button" id="toggleAuthMode">Sign Up</button>
        </div>
    </div>
</main>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const emailInput = document.getElementById("userEmail");
    const submitBtn = document.getElementById("submitBtn");
    const toggleModeBtn = document.getElementById("toggleAuthMode");
    
    // Elements needed for toggling
    const authTitle = document.getElementById("authTitle");
    const authSubheading = document.getElementById("authSubheading");
    const authDescriptor = document.getElementById("authDescriptor");
    const toggleText = document.getElementById("toggleText");

    let isLoginMode = true;

    // 1. Monitor Input Values
    if (emailInput && submitBtn) {
        emailInput.addEventListener("input", () => {
            if (emailInput.value.trim().includes("@")) {
                submitBtn.disabled = false;
                submitBtn.classList.add("active");
            } else {
                submitBtn.disabled = true;
                submitBtn.classList.remove("active");
            }
        });
    }

    // 2. Dynamic Mode Toggler (Only runs if toggleModeBtn exists)
    // 2. Dynamic Mode Toggler
    if (toggleModeBtn) {
        toggleModeBtn.addEventListener("click", () => {
            isLoginMode = !isLoginMode;
            const form = document.getElementById("authForm");
            
            if (isLoginMode) {
                form.action = "process_auth.php"; // Point to login
                authTitle.textContent = "MY DHX ACCOUNT";
                authSubheading.textContent = "CONTINUE WITH YOUR EMAIL ADDRESS";
                authDescriptor.textContent = "Sign in with your email and password or create a profile if you are new.";
                toggleText.textContent = "Don't have an account?";
                toggleModeBtn.textContent = "Sign Up";
            } else {
                form.action = "process_register.php"; // Point to registration
                authTitle.textContent = "CREATE ACCOUNT";
                authSubheading.textContent = "JOIN DISKI HERITAGE EXCHANGE";
                authDescriptor.textContent = "Set up a verified profile to list vintage kits and securely collect earnings.";
                toggleText.textContent = "Already have an account?";
                toggleModeBtn.textContent = "Sign In";
            }
        });
    }
});
</script>