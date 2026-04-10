<?php
header('Content-Type: application/javascript');
?>
// Enhanced auth-enabled login script with better UX and error handling

(() => {
  const API_URL = window.API_URL || "http://localhost:4000";
  const form = document.getElementById("loginForm");
  const emailEl = document.getElementById("email");
  const passEl = document.getElementById("password");
  const toggleBtn = document.getElementById("togglePassword");
  const feedback = document.getElementById("feedback");
  const submitBtn = document.getElementById("submitBtn");

  function setFeedback(msg, err = false) {
    feedback.textContent = msg;
    feedback.className = err ? "error" : "success";
    feedback.style.display = "block";
  }

  function clearFeedback() {
    feedback.textContent = "";
    feedback.className = "";
    feedback.style.display = "none";
  }

  // Password visibility toggle
  if (toggleBtn) {
    toggleBtn.addEventListener("click", () => {
      const type = passEl.type === "password" ? "text" : "password";
      passEl.type = type;
      toggleBtn.textContent = type === "password" ? "👁️" : "🙈";
      toggleBtn.setAttribute("aria-pressed", type !== "password");
    });
  }

  // Email validation
  function validEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  // Enhanced password validation
  function validatePassword(password) {
    if (!password) {
      return { valid: false, message: "Password is required" };
    }
    if (password.length < 6) {
      return {
        valid: false,
        message: "Password must be at least 6 characters",
      };
    }
    return { valid: true };
  }

  // Login function
  async function attemptLogin(email, password) {
    submitBtn.disabled = true;
    submitBtn.classList.add("loading");
    const originalText = submitBtn.textContent;
    submitBtn.textContent = "Signing in...";
    setFeedback("Signing in...");

    try {
      const res = await fetch(API_URL + "/api/auth/login", {
        method: "POST",
        credentials: "include",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, password }),
      });

      const data = await res.json();

      if (!res.ok) {
        throw new Error(data.error || "Sign in failed");
      }

      if (data.accessToken) {
        localStorage.setItem("accessToken", data.accessToken);
        setFeedback("Welcome back! Redirecting…");

        setTimeout(() => {
          window.location.href = "index.html";
        }, 700);
      } else {
        throw new Error("No access token received");
      }
    } catch (err) {
      console.error("Login error:", err);
      let errorMessage = err.message || "Error signing in";

      if (errorMessage.includes("Failed to fetch")) {
        errorMessage =
          "Cannot connect to server. Please make sure the server is running.";
      } else if (errorMessage.includes("Invalid credentials")) {
        errorMessage = "Invalid email or password. Please try again.";
      }

      setFeedback(errorMessage, true);

      form.style.animation = "shake 0.5s";
      setTimeout(() => {
        form.style.animation = "";
      }, 500);
    } finally {
      submitBtn.disabled = false;
      submitBtn.classList.remove("loading");
      submitBtn.textContent = originalText;
      setTimeout(clearFeedback, 5000);
    }
  }

  // Form submission
  if (form) {
    form.addEventListener("submit", (ev) => {
      ev.preventDefault();
      clearFeedback();

      const email = emailEl.value.trim();
      const password = passEl.value;

      if (!email) {
        setFeedback("Please enter your email address", true);
        emailEl.focus();
        return;
      }

      if (!validEmail(email)) {
        setFeedback("Please enter a valid email address", true);
        emailEl.focus();
        return;
      }

      const passwordCheck = validatePassword(password);
      if (!passwordCheck.valid) {
        setFeedback(passwordCheck.message, true);
        passEl.focus();
        return;
      }

      attemptLogin(email, password);
    });
  }

  if (emailEl) {
    emailEl.addEventListener("blur", () => {
      const email = emailEl.value.trim();
      if (email && !validEmail(email)) {
        emailEl.style.borderColor = "#f44336";
      } else {
        emailEl.style.borderColor = "";
      }
    });

    emailEl.addEventListener("input", () => {
      if (emailEl.style.borderColor === "rgb(244, 67, 54)") {
        emailEl.style.borderColor = "";
      }
    });
  }

  if (passEl) {
    passEl.addEventListener("input", () => {
      if (passEl.style.borderColor === "rgb(244, 67, 54)") {
        passEl.style.borderColor = "";
      }
    });
  }

  (async function checkExisting() {
    const token = localStorage.getItem("accessToken");
    if (!token) return;

    try {
      const me = await fetch(API_URL + "/api/auth/me", {
        headers: { Authorization: "Bearer " + token },
      });

      if (me.ok) {
        setFeedback("Already signed in. Redirecting…");
        setTimeout(() => (window.location.href = "index.html"), 600);
      } else if (me.status === 401) {
        const refresh = await fetch(API_URL + "/api/auth/refresh", {
          method: "POST",
          credentials: "include",
        });

        if (refresh.ok) {
          const data = await refresh.json();
          if (data.accessToken) {
            localStorage.setItem("accessToken", data.accessToken);
            window.location.href = "index.html";
          }
        }
      }
    } catch (e) {
      console.log("Not currently logged in");
    }
  })();

  const demoLink = document.createElement("div");
  demoLink.innerHTML = `
    <div style="margin-top: 20px; padding: 15px; background: rgba(123,123,255,0.1); border-radius: 8px; font-size: 14px; color: var(--text-secondary);">
      <strong>Demo Account:</strong><br>
      Email: demo@example.com<br>
      Password: password123
      <button id="useDemoBtn" style="margin-top: 10px; padding: 8px 16px; background: var(--accent); color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 13px;">
        Use Demo Credentials
      </button>
    </div>
  `;

  if (form && feedback) {
    feedback.parentNode.appendChild(demoLink);

    document.getElementById("useDemoBtn")?.addEventListener("click", () => {
      emailEl.value = "demo@example.com";
      passEl.value = "password123";
      emailEl.dispatchEvent(new Event("input"));
      passEl.dispatchEvent(new Event("input"));
    });
  }

  if (!document.getElementById("shake-animation")) {
    const style = document.createElement("style");
    style.id = "shake-animation";
    style.textContent = `
      @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-10px); }
        20%, 40%, 60%, 80% { transform: translateX(10px); }
      }
    `;
    document.head.appendChild(style);
  }

  console.log("✅ Login script initialized");
})();
