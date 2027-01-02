<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TutorLink PH — Online Tutor Finder System</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Inter -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            brand: {
              50: '#eef2ff',
              100: '#e0e7ff',
              500: '#6366f1',
              600: '#4f46e5',
              700: '#4338ca',
              800: '#3730a3',
              900: '#312e81',
            }
          }
        }
      }
    }
  </script>
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8fafc;
      color: #0f172a;
    }
    /* Custom scrollbar for messenger & modals */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #f1f5f9;
    }
    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }
    .star-btn {
      transition: transform 0.15s ease, color 0.15s ease;
    }
    .star-btn:hover {
      transform: scale(1.2);
    }
    .reaction-pill {
      transition: transform 0.14s ease, background-color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .reaction-pill:hover {
      transform: translateY(-1px) scale(1.03);
    }
    .fb-reaction-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 9999px;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.18);
      flex-shrink: 0;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col">

  <!-- Toast Notification Container -->
  <div id="toast-container" class="fixed top-4 right-4 z-[100] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <!-- Top Navigation Bar -->
  <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      <!-- Brand Logo -->
      <div class="flex items-center gap-2.5 cursor-pointer" onclick="handleLogoClick()">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-600 to-blue-600 flex items-center justify-center text-white shadow-md">
          <i class="fa-solid fa-graduation-cap text-lg"></i>
        </div>
        <div>
          <span class="font-extrabold text-xl tracking-tight text-slate-900">Tutor<span class="text-brand-600">Link</span></span>
          <span class="hidden sm:inline-block text-[11px] font-semibold uppercase tracking-wider bg-brand-50 text-brand-700 px-2 py-0.5 rounded-full ml-1.5">PH System</span>
        </div>
      </div>

      <!-- Navigation Links (Dynamic based on Auth State) -->
      <nav id="nav-actions" class="flex items-center gap-2 sm:gap-3">
        <!-- Populated by JS -->
      </nav>
    </div>
  </header>

  <!-- Main Content Container -->
  <main id="app-root" class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Views injected here by JS -->
  </main>

  <!-- Footer -->
  <footer class="bg-white border-t border-slate-200 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-slate-500">
      <div class="flex items-center gap-2">
        <i class="fa-solid fa-book-open-reader text-brand-600"></i>
        <span><strong>Online Tutor Finder System</strong> — Full Flow (Student, Tutor & Admin)</span>
      </div>
      <div class="flex items-center gap-3">
        <button onclick="openLoadSampleConfirmModal()" class="text-xs font-medium text-brand-600 hover:text-brand-800 underline transition flex items-center gap-1">
          <i class="fa-solid fa-database"></i> Load Sample Data
        </button>
        <span class="text-slate-300">|</span>
        <button onclick="openClearAllConfirmModal()" class="text-xs font-medium text-slate-500 hover:text-rose-600 underline transition flex items-center gap-1">
          <i class="fa-solid fa-trash-can"></i> Clear All Data
        </button>
      </div>
    </div>
  </footer>

  <!-- ==================== MODALS ==================== -->

  <!-- 1. Tutor Full Profile, Book & Rate Modal -->
  <div id="tutor-detail-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-3xl w-full shadow-2xl overflow-hidden my-auto max-h-[92vh] flex flex-col">
      <div class="px-6 py-4 bg-gradient-to-r from-brand-700 to-blue-600 text-white flex items-center justify-between">
        <h3 class="font-bold text-lg flex items-center gap-2">
          <i class="fa-solid fa-id-card"></i> Tutor Full Profile & Credentials
        </h3>
        <button onclick="closeModal('tutor-detail-modal')" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center text-white transition">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div id="tutor-detail-content" class="p-6 overflow-y-auto space-y-6">
        <!-- Populated dynamically -->
      </div>
    </div>
  </div>

  <!-- 2. Create / Edit Tutor Post Modal -->
  <div id="post-form-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-xl w-full shadow-2xl overflow-hidden my-auto max-h-[92vh] flex flex-col">
      <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
        <h3 id="post-modal-title" class="font-bold text-lg text-slate-800">Create Tutoring Post</h3>
        <button onclick="closeModal('post-form-modal')" class="w-8 h-8 rounded-full hover:bg-slate-200 flex items-center justify-center text-slate-500">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <form id="tutor-post-form" onsubmit="handleSavePost(event)" class="p-6 space-y-4 overflow-y-auto">
        <input type="hidden" id="post-id" />
        <input type="hidden" id="post-image-data" />
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Post Headline / Announcement *</label>
          <textarea id="post-content" rows="3" required placeholder='Hal. "Naghahanap ako ng maturuan, Math for Grade 7-10, 150 per hour, CDO area."' class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"></textarea>
        </div>

        <!-- Optional Post Image Upload -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 space-y-2.5">
          <div class="flex items-center justify-between gap-2">
            <label for="post-image-file" class="text-xs font-bold text-slate-700 flex items-center gap-1.5 cursor-pointer">
              <i class="fa-solid fa-image text-brand-600"></i> Optional Post Photo / Poster
            </label>
            <button type="button" id="post-image-remove-btn" onclick="clearPostImageInput()" class="hidden text-[11px] font-bold text-rose-600 hover:underline">
              <i class="fa-solid fa-trash mr-0.5"></i> Remove Photo
            </button>
          </div>
          <input type="file" id="post-image-file" accept="image/*" onchange="handlePostImageFileChange(event)" class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 cursor-pointer" />
          <div id="post-image-preview-wrap" class="hidden pt-1">
            <img id="post-image-preview" src="" alt="Post image preview" class="w-full max-h-48 object-cover rounded-xl border border-slate-200" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Subject Focus *</label>
            <select id="post-subject" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none bg-white">
              <option value="Mathematics">Mathematics</option>
              <option value="English">English</option>
              <option value="Science">Science</option>
              <option value="Filipino">Filipino</option>
              <option value="Programming / IT">Programming / IT</option>
              <option value="Accounting">Accounting</option>
              <option value="General Subjects">General Subjects (Elem/HS)</option>
              <option value="Other / Custom Subject">Other / Custom Subject</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Grade / Level *</label>
            <input type="text" id="post-level" required placeholder="e.g., Grade 7-10 / College" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none" />
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Rate / Hour (₱) *</label>
            <input type="number" id="post-rate" min="50" required placeholder="150" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none" />
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Mode *</label>
            <select id="post-mode" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none bg-white">
              <option value="Online Video Call (Face-to-Face Style)">Online Video Call (Face-to-Face Style)</option>
              <option value="Online Chatting (via Messenger / Facebook)">Online Chatting (via Messenger / Facebook)</option>
              <option value="Face-to-Face (In-Person)">Face-to-Face (In-Person)</option>
              <option value="Hybrid (Online & Face-to-Face)">Hybrid (Online & Face-to-Face)</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Area / Location *</label>
            <input type="text" id="post-location" required placeholder="e.g., CDO Area" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none" />
          </div>
        </div>
        <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-3 text-xs text-indigo-800 flex items-start gap-2">
          <i class="fa-solid fa-circle-info mt-0.5 text-indigo-600"></i>
          <span>Your Educational Background, Skills, Points, and Badge will automatically attach to this post so Students can verify your credentials.</span>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="closeModal('post-form-modal')" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">Cancel</button>
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-sm transition">Save & Publish Post</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 3. Report User Modal -->
  <div id="report-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden">
      <div class="px-6 py-4 bg-rose-600 text-white flex items-center justify-between">
        <h3 class="font-bold text-base flex items-center gap-2"><i class="fa-solid fa-flag"></i> Report Account to Admin</h3>
        <button onclick="closeModal('report-modal')" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center text-white">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <form onsubmit="handleSubmitReport(event)" class="p-6 space-y-4">
        <input type="hidden" id="report-target-id" />
        <p class="text-sm text-slate-600">Reporting user: <strong id="report-target-name" class="text-slate-900"></strong></p>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Reason for Report *</label>
          <select id="report-reason" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
            <option value="Fake Account / False Credentials">Fake Account / False Credentials</option>
            <option value="No-Show / Unprofessional Behavior">No-Show / Unprofessional Behavior</option>
            <option value="Spam or Misleading Post">Spam or Misleading Post</option>
            <option value="Inappropriate Messages">Inappropriate Messages</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Additional Details *</label>
          <textarea id="report-details" rows="3" required placeholder="Describe the issue for the Admin..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:ring-2 focus:ring-rose-500"></textarea>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="closeModal('report-modal')" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-semibold">Cancel</button>
          <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold">Submit Report</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 4. Custom Confirmation Modal (Replaces confirm()) -->
  <div id="confirm-modal" class="fixed inset-0 z-[60] hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full shadow-2xl p-6 space-y-4">
      <div class="flex items-center gap-3">
        <div id="confirm-icon-wrap" class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
          <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div>
          <h4 id="confirm-title" class="font-bold text-slate-900">Confirm Action</h4>
          <p id="confirm-message" class="text-xs text-slate-600 mt-0.5">Are you sure you want to proceed?</p>
        </div>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button onclick="closeModal('confirm-modal')" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold hover:bg-slate-50">Cancel</button>
        <button id="confirm-yes-btn" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">Confirm</button>
      </div>
    </div>
  </div>

  <!-- ==================== JAVASCRIPT APPLICATION LOGIC (LOCALSTORAGE + FIREBASE FIRESTORE) ==================== -->
  <script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
    import { getAnalytics } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-analytics.js";
    import {
      getFirestore,
      doc,
      getDoc,
      setDoc,
      onSnapshot
    } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";

    const firebaseConfig = {
      apiKey: "AIzaSyDKyWbKoEuLxsWhUNPPDLthoBxxlRfw7tI",
      authDomain: "ailyn-system.firebaseapp.com",
      projectId: "ailyn-system",
      storageBucket: "ailyn-system.firebasestorage.app",
      messagingSenderId: "531124310649",
      appId: "1:531124310649:web:6a3bb6162d7aa0f1457aa8",
      measurementId: "G-PF7HZ6JMF0"
    };

    const app = initializeApp(firebaseConfig);
    try { getAnalytics(app); } catch (_) {}
    const dbCloud = getFirestore(app);
    const cloudDocRef = doc(dbCloud, "tutorlink_ph_state", "main_db");

    window.__firebaseSync = {
      status: "Local Cache",
      isApplyingRemote: false,
      pushToCloud: async function (dbPayload) {
        if (window.__firebaseSync.isApplyingRemote) return;
        try {
          await setDoc(cloudDocRef, {
            payload: JSON.stringify(dbPayload),
            updatedAt: Date.now()
          });
          window.__firebaseSync.status = "Cloud Synced";
          if (typeof window.updateSyncBadgeUI === "function") {
            window.updateSyncBadgeUI();
          }
        } catch (err) {
          console.warn("Firestore save fallback to localStorage:", err);
          window.__firebaseSync.status = "Local Only";
          if (typeof window.updateSyncBadgeUI === "function") {
            window.updateSyncBadgeUI();
          }
        }
      },
      startListener: async function () {
        try {
          const snap = await getDoc(cloudDocRef);
          if (snap.exists() && snap.data()?.payload) {
            const remoteDb = JSON.parse(snap.data().payload);
            window.__firebaseSync.isApplyingRemote = true;
            localStorage.setItem("tutorlink_ph_db_v3", JSON.stringify(remoteDb));
            window.__firebaseSync.isApplyingRemote = false;
            window.__firebaseSync.status = "Cloud Synced";
            if (typeof window.renderApp === "function") {
              window.renderApp();
            }
          } else {
            window.__firebaseSync.status = "Cloud Ready";
          }
        } catch (err) {
          console.warn("Firestore initial read fallback:", err);
          window.__firebaseSync.status = "Local Only";
        }

        try {
          onSnapshot(cloudDocRef, (snap) => {
            if (!snap.exists() || !snap.data()?.payload) return;
            const remoteStr = snap.data().payload;
            const currentLocalStr = localStorage.getItem("tutorlink_ph_db_v3");
            if (remoteStr !== currentLocalStr) {
              window.__firebaseSync.isApplyingRemote = true;
              localStorage.setItem("tutorlink_ph_db_v3", remoteStr);
              window.__firebaseSync.isApplyingRemote = false;
              window.__firebaseSync.status = "Cloud Synced";
              if (typeof window.renderApp === "function") {
                window.renderApp();
              }
            }
          });
        } catch (_) {}
      }
    };

    window.__firebaseSync.startListener();
  </script>

  <script>
    /**
     * STORAGE KEYS & EMPTY DEFAULT STATE (NO PRE-POPULATED DATA ON FIRST LOAD)
     */
    const DB_KEY = 'tutorlink_ph_db_v3';
    const SESSION_KEY = 'tutorlink_ph_session_v3';

    const EMPTY_DB = {
      users: [],
      posts: [],
      ratings: [],
      bookings: [],
      messages: [],
      reports: []
    };

    const SAMPLE_DATA = {
      users: [
        {
          id: 'admin_1',
          role: 'admin',
          fullName: 'System Administrator',
          age: 29,
          address: 'Pagadian City, Zamboanga del Sur',
          contact: '0917-000-0001',
          email: 'admin@tutorfinder.ph',
          password: '123'
        },
        {
          id: 'tutor_1',
          role: 'tutor',
          fullName: 'Engr. Marco Reyes',
          age: 24,
          address: 'San Pedro, Pagadian City',
          contact: '0917-555-1234',
          email: 'marco@tutor.ph',
          password: '123',
          profileImage: '',
          education: 'College Graduate (Licensed Civil Engineer)',
          school: 'Western Mindanao State University',
          course: 'BS Civil Engineering',
          experience: '3 years tutoring High School & College Mathematics, Algebra, and Calculus.',
          skills: ['Mathematics', 'Science', 'General Subjects'],
          rate: 150,
          mode: 'Online & Face-to-Face',
          location: 'Pagadian City Area',
          fbLink: 'https://www.facebook.com',
          points: 64
        },
        {
          id: 'tutor_2',
          role: 'tutor',
          fullName: 'Clarissa Mae Santos',
          age: 22,
          address: 'Balangasan, Pagadian City',
          contact: '0926-888-4321',
          email: 'clarissa@tutor.ph',
          password: '123',
          profileImage: '',
          education: 'College Graduate (Cum Laude)',
          school: 'Saint Columban College',
          course: 'BSEd Major in English',
          experience: '2 years private tutor for Reading Comprehension, Grammar, and Essay Writing.',
          skills: ['English', 'Filipino', 'General Subjects'],
          rate: 180,
          mode: 'Online',
          location: 'Pagadian / Nationwide Online',
          fbLink: 'https://www.facebook.com',
          points: 112
        },
        {
          id: 'tutor_3',
          role: 'tutor',
          fullName: 'Joshua Lim',
          age: 21,
          address: 'Gatas, Pagadian City',
          contact: '0935-222-9876',
          email: 'joshua@tutor.ph',
          password: '123',
          profileImage: '',
          education: '4th Year College Student',
          school: 'Zamboanga del Sur Provincial Government College',
          course: 'BS Information Technology',
          experience: '1 year peer mentor in Web Development, Java, and Basic Computer Literacy.',
          skills: ['Programming / IT', 'Mathematics'],
          rate: 200,
          mode: 'Face-to-Face',
          location: 'Gatas, Pagadian City',
          fbLink: '',
          points: 32
        },
        {
          id: 'student_1',
          role: 'student',
          fullName: 'Alyssa Gomez',
          age: 16,
          address: 'Kawit, Pagadian City',
          contact: '0918-444-7788',
          email: 'alyssa@student.ph',
          password: '123'
        }
      ],
      posts: [
        {
          id: 'post_1',
          tutorId: 'tutor_1',
          content: 'Naghahanap ako ng maturuan, Math for Grade 7-10, 150 per hour, Pagadian City area. Patient and step-by-step teaching style!',
          image: '',
          reactions: {},
          comments: [],
          subject: 'Mathematics',
          level: 'Grade 7 - 10',
          rate: 150,
          mode: 'Online & Face-to-Face',
          location: 'Pagadian City Area',
          createdAt: '2026-12-07 09:30 AM'
        },
        {
          id: 'post_2',
          tutorId: 'tutor_2',
          content: 'Offering Online English Tutoring (Grammar, Public Speaking, Thesis/Essay Proofreading) for Elementary to Senior High.',
          image: '',
          reactions: {},
          comments: [],
          subject: 'English',
          level: 'Grade 4 - 12',
          rate: 180,
          mode: 'Online',
          location: 'Pagadian / Nationwide Online',
          createdAt: '2026-12-07 02:15 PM'
        },
        {
          id: 'post_3',
          tutorId: 'tutor_3',
          content: 'Need help with HTML, CSS, JavaScript, or Java capstone projects? Available for Face-to-Face sessions around Pagadian City.',
          image: '',
          reactions: {},
          comments: [],
          subject: 'Programming / IT',
          level: 'SHS & College',
          rate: 200,
          mode: 'Face-to-Face',
          location: 'Pagadian City',
          createdAt: '2026-12-08 08:00 AM'
        }
      ],
      ratings: [
        {
          id: 'rat_1',
          tutorId: 'tutor_1',
          studentId: 'student_1',
          studentName: 'Alyssa Gomez',
          stars: 5,
          pointsEarned: 10,
          comment: 'Sobrang galing magturo ni Engr. Marco! Pumasa ako sa Algebra exam namin.',
          date: '2026-12-05'
        },
        {
          id: 'rat_2',
          tutorId: 'tutor_2',
          studentId: 'student_1',
          studentName: 'Alyssa Gomez',
          stars: 5,
          pointsEarned: 10,
          comment: 'Very kind and articulate. Highly recommended English tutor!',
          date: '2026-12-06'
        }
      ],
      bookings: [
        {
          id: 'book_1',
          tutorId: 'tutor_1',
          studentId: 'student_1',
          studentName: 'Alyssa Gomez',
          subject: 'Mathematics',
          date: '2026-12-10',
          time: '16:00',
          mode: 'Face-to-Face',
          notes: 'Need help with Quadratic Equations.',
          status: 'Accepted'
        }
      ],
      messages: [
        {
          id: 'msg_1',
          senderId: 'student_1',
          receiverId: 'tutor_1',
          text: 'Hello po Engr. Marco! Available po ba kayo this Thursday for Grade 9 Math?',
          timestamp: '10:05 AM'
        },
        {
          id: 'msg_2',
          senderId: 'tutor_1',
          receiverId: 'student_1',
          text: 'Hi Alyssa! Yes, available ako Thursday 4:00 PM onwards. Pwede mo na i-book sa profile ko.',
          timestamp: '10:08 AM'
        }
      ],
      reports: []
    };

    function getReactionBadgeSVG(reactionKey, sizePx = 18) {
      if (reactionKey === 'pink_heart') {
        return `<span class="fb-reaction-badge bg-gradient-to-br from-pink-400 to-rose-500 text-white" style="width:${sizePx}px;height:${sizePx}px;"><svg viewBox="0 0 24 24" class="w-[68%] h-[68%] fill-current" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg></span>`;
      }
      if (reactionKey === 'korean_oppa_like') {
        return `<span class="fb-reaction-badge bg-gradient-to-br from-blue-500 to-indigo-600 text-white" style="width:${sizePx}px;height:${sizePx}px;"><svg viewBox="0 0 24 24" class="w-[68%] h-[68%] fill-current" aria-hidden="true"><path d="M2 20h4V9H2v11zm21-10.5c0-.83-.67-1.5-1.5-1.5h-6.31l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L13.17 2 6.59 8.59C6.22 8.95 6 9.45 6 10v9c0 1.1.9 2 2 2h9c.83 0 1.54-.5 1.84-1.22l3.02-7.05c.09-.23.14-.47.14-.73v-2z"/></svg></span>`;
      }
      return `<span class="fb-reaction-badge bg-gradient-to-br from-amber-400 to-red-500 text-white" style="width:${sizePx}px;height:${sizePx}px;"><svg viewBox="0 0 24 24" class="w-[74%] h-[74%]" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="1.6" opacity="0.35"/><path d="M6.5 8.2l3.4 1.8M17.5 8.2l-3.4 1.8" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/><circle cx="8.8" cy="11.6" r="1.4" fill="currentColor"/><circle cx="15.2" cy="11.6" r="1.4" fill="currentColor"/><path d="M8.5 16.5c1.1-1.3 2.2-1.9 3.5-1.9s2.4.6 3.5 1.9" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span>`;
    }

    const POST_REACTIONS = [
      { key: 'pink_heart', label: 'Pink Heart', activeClasses: 'bg-pink-50 text-pink-700 border-pink-400 font-bold shadow-xs' },
      { key: 'korean_oppa_like', label: 'Korean Oppa Like', activeClasses: 'bg-indigo-50 text-indigo-700 border-indigo-400 font-bold shadow-xs' },
      { key: 'cute_angry', label: 'Cute Angry', activeClasses: 'bg-rose-50 text-rose-700 border-rose-400 font-bold shadow-xs' }
    ];

    const TEACHING_MODES = [
      'Online Video Call (Face-to-Face Style)',
      'Online Chatting (via Messenger / Facebook)',
      'Face-to-Face (In-Person)',
      'Hybrid (Online & Face-to-Face)'
    ];

    function parseCustomSubjects(rawInput) {
      if (!rawInput) return [];
      return String(rawInput).split(',').map(s => s.trim()).filter(Boolean);
    }

    function mergeUniqueSubjects(checkboxValues, customRawInput) {
      const customList = parseCustomSubjects(customRawInput);
      const combined = [...(checkboxValues || []), ...customList];
      const seen = new Set();
      return combined.filter(item => {
        const key = item.toLowerCase();
        if (seen.has(key)) return false;
        seen.add(key);
        return true;
      });
    }

    function renderTeachingModeOptions(selectedMode = '') {
      const normalizedSelected = selectedMode || TEACHING_MODES[0];
      const hasMatch = TEACHING_MODES.includes(normalizedSelected);
      const optionsHtml = TEACHING_MODES.map(mode =>
        `<option value="${escapeHTML(mode)}" ${normalizedSelected === mode ? 'selected' : ''}>${escapeHTML(mode)}</option>`
      ).join('');
      const legacyOption = !hasMatch && selectedMode
        ? `<option value="${escapeHTML(selectedMode)}" selected>${escapeHTML(selectedMode)}</option>`
        : '';
      return legacyOption + optionsHtml;
    }

    let pendingSignupTutorAvatar = '';
    let pendingEditTutorAvatar = null;

    /**
     * HYBRID DATABASE HELPER FUNCTIONS (localStorage + Firebase Firestore)
     */
    function getDB() {
      const raw = localStorage.getItem(DB_KEY);
      if (!raw) {
        const cleanCopy = JSON.parse(JSON.stringify(EMPTY_DB));
        localStorage.setItem(DB_KEY, JSON.stringify(cleanCopy));
        return cleanCopy;
      }
      try {
        const parsed = JSON.parse(raw);
        return {
          users: Array.isArray(parsed.users) ? parsed.users : [],
          posts: Array.isArray(parsed.posts) ? parsed.posts : [],
          ratings: Array.isArray(parsed.ratings) ? parsed.ratings : [],
          bookings: Array.isArray(parsed.bookings) ? parsed.bookings : [],
          messages: Array.isArray(parsed.messages) ? parsed.messages : [],
          reports: Array.isArray(parsed.reports) ? parsed.reports : []
        };
      } catch (err) {
        console.error('Error parsing database:', err);
        return JSON.parse(JSON.stringify(EMPTY_DB));
      }
    }

    function saveDB(db) {
      localStorage.setItem(DB_KEY, JSON.stringify(db));
      if (window.__firebaseSync && typeof window.__firebaseSync.pushToCloud === 'function') {
        window.__firebaseSync.pushToCloud(db);
      }
    }

    function updateSyncBadgeUI() {
      const badge = document.getElementById('cloud-sync-badge');
      if (!badge) return;
      const st = window.__firebaseSync?.status || 'Local Cache';
      badge.textContent = st;
    }

    window.updateSyncBadgeUI = updateSyncBadgeUI;

    function getCurrentUser() {
      const id = localStorage.getItem(SESSION_KEY);
      if (!id) return null;
      const db = getDB();
      return db.users.find(u => u.id === id) || null;
    }

    function setCurrentUser(userId) {
      if (userId) {
        localStorage.setItem(SESSION_KEY, userId);
      } else {
        localStorage.removeItem(SESSION_KEY);
      }
    }

    function readImageFileAsDataURL(file, maxSizeBytes = 900000) {
      return new Promise((resolve, reject) => {
        if (!file) { resolve(''); return; }
        if (!file.type || !file.type.startsWith('image/')) {
          reject(new Error('Please select a valid image file (JPG, PNG, WEBP, GIF).'));
          return;
        }
        if (file.size > maxSizeBytes) {
          reject(new Error('Image should be under 900KB so Firestore cloud sync stays fast.'));
          return;
        }
        const reader = new FileReader();
        reader.onload = () => resolve(String(reader.result || ''));
        reader.onerror = () => reject(new Error('Failed to read image file.'));
        reader.readAsDataURL(file);
      });
    }

    function renderAvatarBadge(user, sizeClasses = 'w-12 h-12 rounded-2xl text-lg', gradientClasses = 'from-brand-600 to-blue-500') {
      const name = user && user.fullName ? user.fullName : 'U';
      const initial = escapeHTML(name.charAt(0).toUpperCase());
      if (user && user.profileImage) {
        return `<img src="${user.profileImage}" alt="${escapeHTML(name)}" class="${sizeClasses} object-cover shrink-0 border border-slate-200 shadow-sm" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" /><div class="${sizeClasses} hidden bg-gradient-to-br ${gradientClasses} text-white font-extrabold items-center justify-center shrink-0 shadow-sm">${initial}</div>`;
      }
      return `<div class="${sizeClasses} bg-gradient-to-br ${gradientClasses} text-white font-extrabold flex items-center justify-center shrink-0 shadow-sm">${initial}</div>`;
    }

    function getPointsForStars(stars) {
      const map = { 5: 10, 4: 7, 3: 5, 2: 2, 1: 0 };
      return map[Number(stars)] ?? 0;
    }

    function getTutorBadge(points) {
      const pts = Number(points) || 0;
      if (pts > 100) return { label: 'Star Tutor', icon: 'fa-crown', classes: 'bg-amber-100 text-amber-800 border-amber-300', nextText: 'Highest Tier Reached!' };
      if (pts >= 51) return { label: 'Top Tutor', icon: 'fa-award', classes: 'bg-purple-100 text-purple-800 border-purple-300', nextText: `${101 - pts} pts to Star Tutor` };
      if (pts >= 21) return { label: 'Trusted Tutor', icon: 'fa-shield-halved', classes: 'bg-emerald-100 text-emerald-800 border-emerald-300', nextText: `${51 - pts} pts to Top Tutor` };
      return { label: 'New Tutor', icon: 'fa-seedling', classes: 'bg-sky-100 text-sky-800 border-sky-300', nextText: `${21 - pts} pts to Trusted Tutor` };
    }

    function getTutorAverageRating(tutorId, db) {
      const tutorRatings = db.ratings.filter(r => r.tutorId === tutorId);
      if (tutorRatings.length === 0) return { avg: 0, count: 0 };
      const sum = tutorRatings.reduce((acc, r) => acc + Number(r.stars), 0);
      return { avg: (sum / tutorRatings.length).toFixed(1), count: tutorRatings.length };
    }

    let activeAuthTab = 'login';
    let activeDashboardTab = 'main';
    let activeChatPartnerId = null;

    let studentFilters = {
      search: '',
      subject: 'All',
      location: '',
      maxPrice: '',
      minRating: '0',
      mode: 'All'
    };

    function showToast(message, type = 'success') {
      const container = document.getElementById('toast-container');
      if (!container) return;
      const toast = document.createElement('div');
      const styles = {
        success: 'bg-emerald-600 text-white',
        error: 'bg-rose-600 text-white',
        info: 'bg-slate-800 text-white'
      };
      const icons = {
        success: 'fa-circle-check',
        error: 'fa-circle-exclamation',
        info: 'fa-circle-info'
      };
      toast.className = `${styles[type] || styles.info} px-4 py-3 rounded-xl shadow-lg flex items-center gap-2.5 text-sm font-medium pointer-events-auto transform transition-all duration-300 translate-y-0 opacity-100`;
      toast.innerHTML = `<i class="fa-solid ${icons[type] || icons.info}"></i><span>${escapeHTML(message)}</span>`;
      container.appendChild(toast);
      setTimeout(() => {
        toast.classList.add('opacity-0', '-translate-y-2');
        setTimeout(() => toast.remove(), 300);
      }, 3200);
    }

    function openModal(id) { document.getElementById(id)?.classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id)?.classList.add('hidden'); }

    let pendingConfirmCallback = null;

    function showConfirmDialog(title, message, onConfirm) {
      pendingConfirmCallback = typeof onConfirm === 'function' ? onConfirm : null;
      const titleEl = document.getElementById('confirm-title');
      const msgEl = document.getElementById('confirm-message');
      const yesBtn = document.getElementById('confirm-yes-btn');
      if (titleEl) titleEl.textContent = title || 'Confirm Action';
      if (msgEl) msgEl.textContent = message || 'Are you sure you want to proceed?';
      if (yesBtn) {
        yesBtn.onclick = () => {
          const cb = pendingConfirmCallback;
          pendingConfirmCallback = null;
          closeModal('confirm-modal');
          if (cb) cb();
        };
      }
      openModal('confirm-modal');
    }

    function openLoadSampleConfirmModal() {
      showConfirmDialog(
        'Load Sample Data?',
        'This will populate optional sample Tutors, Students, Posts, Bookings, and Messages in LocalStorage & Firestore.',
        () => {
          const copy = JSON.parse(JSON.stringify(SAMPLE_DATA));
          saveDB(copy);
          localStorage.removeItem(SESSION_KEY);
          activeChatPartnerId = null;
          activeAuthTab = 'login';
          renderApp();
          showToast('Sample data loaded & synced!', 'success');
        }
      );
    }

    function openClearAllConfirmModal() {
      showConfirmDialog(
        'Clear All Data?',
        'This will wipe all users, posts, bookings, messages, ratings, and reports in LocalStorage & Firestore.',
        () => {
          const copy = JSON.parse(JSON.stringify(EMPTY_DB));
          saveDB(copy);
          localStorage.removeItem(SESSION_KEY);
          activeChatPartnerId = null;
          activeAuthTab = 'login';
          renderApp();
          showToast('All data cleared.', 'info');
        }
      );
    }

    function handleLogoClick() {
      activeDashboardTab = 'main';
      if (!getCurrentUser()) activeAuthTab = 'login';
      renderApp();
    }

    function renderApp() {
      const user = getCurrentUser();
      renderNavbar(user);
      const root = document.getElementById('app-root');
      if (!user) {
        root.innerHTML = renderAuthView();
      } else if (user.role === 'student') {
        root.innerHTML = renderStudentDashboard(user);
      } else if (user.role === 'tutor') {
        root.innerHTML = renderTutorDashboard(user);
      } else if (user.role === 'admin') {
        root.innerHTML = renderAdminDashboard(user);
      }
      updateSyncBadgeUI();
    }

    window.renderApp = renderApp;

    function renderNavbar(user) {
      const nav = document.getElementById('nav-actions');
      const syncText = window.__firebaseSync?.status || 'Local Cache';
      const syncPill = `<span id="cloud-sync-badge" class="hidden md:inline-block text-[11px] font-bold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">${escapeHTML(syncText)}</span>`;

      if (!user) {
        nav.innerHTML = `
          ${syncPill}
          <button onclick="switchAuthTab('login')" class="px-3.5 py-2 rounded-xl text-sm font-semibold ${activeAuthTab === 'login' ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100'} transition">Log In</button>
          <button onclick="switchAuthTab('signup-student')" class="px-3.5 py-2 rounded-xl text-sm font-semibold bg-brand-600 hover:bg-brand-700 text-white shadow-sm transition">Sign Up</button>
        `;
        return;
      }

      const roleColors = {
        student: 'bg-blue-100 text-blue-800',
        tutor: 'bg-purple-100 text-purple-800',
        admin: 'bg-rose-100 text-rose-800'
      };

      nav.innerHTML = `
        ${syncPill}
        <div class="flex items-center gap-2 bg-slate-100 px-3 py-1.5 rounded-full">
          <span class="text-xs font-bold uppercase px-2 py-0.5 rounded-full ${roleColors[user.role]}">${user.role}</span>
          <span class="text-sm font-semibold text-slate-800 hidden sm:inline">${escapeHTML(user.fullName)}</span>
        </div>
        <button onclick="handleLogout()" class="px-3.5 py-2 rounded-xl border border-slate-300 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 text-slate-700 text-sm font-semibold transition flex items-center gap-1.5">
          <i class="fa-solid fa-right-from-bracket"></i>
          <span class="hidden sm:inline">Logout</span>
        </button>
      `;
    }

    function switchAuthTab(tab) {
      activeAuthTab = tab;
      if (tab === 'signup-tutor') pendingSignupTutorAvatar = '';
      renderApp();
    }

    async function handleTutorSignupAvatarChange(event) {
      try {
        const file = event.target.files && event.target.files[0];
        if (!file) return;
        const dataUrl = await readImageFileAsDataURL(file);
        pendingSignupTutorAvatar = dataUrl;
        const preview = document.getElementById('tut-signup-avatar-preview');
        const placeholder = document.getElementById('tut-signup-avatar-placeholder');
        const removeBtn = document.getElementById('tut-signup-avatar-remove');
        if (preview) { preview.src = dataUrl; preview.classList.remove('hidden'); }
        if (placeholder) placeholder.classList.add('hidden');
        if (removeBtn) removeBtn.classList.remove('hidden');
      } catch (err) {
        showToast(err.message || 'Unable to load profile image.', 'error');
        event.target.value = '';
      }
    }

    function clearTutorSignupAvatar() {
      pendingSignupTutorAvatar = '';
      const input = document.getElementById('tut-avatar');
      const preview = document.getElementById('tut-signup-avatar-preview');
      const placeholder = document.getElementById('tut-signup-avatar-placeholder');
      const removeBtn = document.getElementById('tut-signup-avatar-remove');
      if (input) input.value = '';
      if (preview) { preview.src = ''; preview.classList.add('hidden'); }
      if (placeholder) placeholder.classList.remove('hidden');
      if (removeBtn) removeBtn.classList.add('hidden');
    }

    function handleLoginSubmit(e) {
      e.preventDefault();
      const email = document.getElementById('login-email').value.trim().toLowerCase();
      const password = document.getElementById('login-password').value;
      const db = getDB();
      const user = db.users.find(u => u.email.toLowerCase() === email && u.password === password);
      if (!user) {
        showToast('Invalid email or password.', 'error');
        return;
      }
      setCurrentUser(user.id);
      activeDashboardTab = 'main';
      showToast(`Welcome back, ${user.fullName}!`, 'success');
      renderApp();
    }

    function handleStudentSignup(e) {
      e.preventDefault();
      const db = getDB();
      const email = document.getElementById('stu-email').value.trim();
      if (db.users.some(u => u.email.toLowerCase() === email.toLowerCase())) {
        showToast('Email is already registered!', 'error');
        return;
      }
      const newUser = {
        id: 'student_' + Date.now(),
        role: 'student',
        fullName: document.getElementById('stu-name').value.trim(),
        age: Number(document.getElementById('stu-age').value),
        address: document.getElementById('stu-address').value.trim(),
        contact: document.getElementById('stu-contact').value.trim(),
        email,
        password: document.getElementById('stu-password').value
      };
      db.users.push(newUser);
            fetch('api.php?action=register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(newUser)
      }).catch(err => console.error('MySQL Register Error:', err));

      saveDB(db);
      setCurrentUser(newUser.id);
      activeDashboardTab = 'main';
      showToast('Student account created & saved!', 'success');
      renderApp();
    }

    function handleTutorSignup(e) {
      e.preventDefault();
      const db = getDB();
      const email = document.getElementById('tut-email').value.trim();
      if (db.users.some(u => u.email.toLowerCase() === email.toLowerCase())) {
        showToast('Email is already registered!', 'error');
        return;
      }
      const checkedSkills = Array.from(document.querySelectorAll('input[name="tut-skills"]:checked')).map(el => el.value);
      const customSubjectRaw = document.getElementById('tut-custom-subject')?.value || '';
      const mergedSkills = mergeUniqueSubjects(checkedSkills, customSubjectRaw);
      if (mergedSkills.length === 0) {
        showToast('Please select at least one subject or type a custom subject.', 'error');
        return;
      }
      const newTutor = {
        id: 'tutor_' + Date.now(),
        role: 'tutor',
        fullName: document.getElementById('tut-name').value.trim(),
        age: Number(document.getElementById('tut-age').value),
        address: document.getElementById('tut-address').value.trim(),
        contact: document.getElementById('tut-contact').value.trim(),
        email,
        password: document.getElementById('tut-password').value,
        profileImage: pendingSignupTutorAvatar || '',
        education: document.getElementById('tut-education').value.trim(),
        school: document.getElementById('tut-school').value.trim(),
        course: document.getElementById('tut-course').value.trim(),
        experience: document.getElementById('tut-experience').value.trim(),
        skills: mergedSkills,
        rate: Number(document.getElementById('tut-rate').value),
        mode: document.getElementById('tut-mode').value,
        location: document.getElementById('tut-location').value.trim(),
        fbLink: document.getElementById('tut-fb').value.trim(),
        points: 0
      };
      pendingSignupTutorAvatar = '';
      db.users.push(newTutor);
                 fetch('api.php?action=register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(newTutor)
      }).catch(err => console.error('MySQL Register Error:', err));


      saveDB(db);
      setCurrentUser(newTutor.id);
      activeDashboardTab = 'main';
      showToast('Tutor account created & saved!', 'success');
      renderApp();
    }

    function handleLogout() {
      setCurrentUser(null);
      activeChatPartnerId = null;
      activeAuthTab = 'login';
      showToast('You have logged out.', 'info');
      renderApp();
    }

    function renderAuthView() {
      return `
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start py-4">
          <div class="lg:col-span-5 bg-gradient-to-br from-brand-800 via-brand-700 to-blue-700 text-white rounded-3xl p-7 sm:p-9 shadow-xl space-y-6">
            <div class="inline-flex items-center gap-2 bg-white/15 px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wide">
              <i class="fa-solid fa-cloud-arrow-up text-amber-300"></i>
              <span>LocalStorage + Firebase Cloud Sync</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold leading-tight">Find Trusted Tutors Near You or Online.</h1>
            <p class="text-indigo-100 text-sm leading-relaxed">Saved in your browser cache and synced to Firestore so your data remains available across sessions and devices.</p>
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4 space-y-2">
              <div class="text-xs font-bold uppercase tracking-wider text-amber-300"><i class="fa-solid fa-circle-check mr-1"></i> Persistent Workspace</div>
              <p class="text-xs text-indigo-100 leading-relaxed">Create a <strong>Tutor</strong> or <strong>Student</strong> account on the right, or click <strong>Load Sample Data</strong> in the footer anytime.</p>
            </div>
          </div>

          <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="grid grid-cols-3 border-b border-slate-200 bg-slate-50 text-xs sm:text-sm font-bold">
              <button onclick="switchAuthTab('login')" class="py-4 px-2 text-center border-b-2 transition ${activeAuthTab === 'login' ? 'border-brand-600 text-brand-600 bg-white' : 'border-transparent text-slate-500 hover:text-slate-800'}"><i class="fa-solid fa-right-to-bracket mr-1"></i> Log In</button>
              <button onclick="switchAuthTab('signup-student')" class="py-4 px-2 text-center border-b-2 transition ${activeAuthTab === 'signup-student' ? 'border-brand-600 text-brand-600 bg-white' : 'border-transparent text-slate-500 hover:text-slate-800'}"><i class="fa-solid fa-user-graduate mr-1"></i> Student Sign Up</button>
              <button onclick="switchAuthTab('signup-tutor')" class="py-4 px-2 text-center border-b-2 transition ${activeAuthTab === 'signup-tutor' ? 'border-brand-600 text-brand-600 bg-white' : 'border-transparent text-slate-500 hover:text-slate-800'}"><i class="fa-solid fa-chalkboard-user mr-1"></i> Tutor Sign Up</button>
            </div>
            <div class="p-6 sm:p-8">
              ${activeAuthTab === 'login' ? renderLoginForm() : ''}
              ${activeAuthTab === 'signup-student' ? renderStudentSignupForm() : ''}
              ${activeAuthTab === 'signup-tutor' ? renderTutorSignupForm() : ''}
            </div>
          </div>
        </div>
      `;
    }

    function renderLoginForm() {
      return `
        <form onsubmit="handleLoginSubmit(event)" class="space-y-5 max-w-md mx-auto py-4">
          <div class="text-center mb-6">
            <h2 class="text-2xl font-extrabold text-slate-900">Welcome Back</h2>
            <p class="text-sm text-slate-500 mt-1">Sign in to your registered account</p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Email Address</label>
            <input type="email" id="login-email" required placeholder="Enter your registered email" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-brand-500 outline-none" />
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
            <input type="password" id="login-password" required placeholder="Enter your password" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-brand-500 outline-none" />
          </div>
          <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-md transition">Sign In to Account</button>
        </form>
      `;
    }

    function renderStudentSignupForm() {
      return `
        <form onsubmit="handleStudentSignup(event)" class="space-y-4">
          <div>
            <h2 class="text-xl font-extrabold text-slate-900">Create Student / Client Account</h2>
            <p class="text-xs text-slate-500 mt-0.5">Find qualified tutors, message them, book schedules, and leave ratings.</p>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-slate-700 mb-1">Full Name *</label>
              <input type="text" id="stu-name" required placeholder="Juan Dela Cruz" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Age *</label>
              <input type="number" id="stu-age" min="5" max="99" required placeholder="16" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500" />
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Address *</label>
              <input type="text" id="stu-address" required placeholder="Brgy. Carmen, CDO" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Contact Number *</label>
              <input type="text" id="stu-contact" required placeholder="0917-123-4567" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500" />
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Email Address *</label>
              <input type="email" id="stu-email" required placeholder="juan@email.com" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Password *</label>
              <input type="password" id="stu-password" required placeholder="Create password" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500" />
            </div>
          </div>
          <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-md transition mt-2">Create Student Account</button>
        </form>
      `;
    }

    function renderTutorSignupForm() {
      const subjects = ['Mathematics', 'English', 'Science', 'Filipino', 'Programming / IT', 'Accounting', 'General Subjects'];
      const hasAvatar = Boolean(pendingSignupTutorAvatar);
      return `
        <form onsubmit="handleTutorSignup(event)" class="space-y-5 max-h-[72vh] overflow-y-auto pr-1">
          <div>
            <h2 class="text-xl font-extrabold text-slate-900">Register as a Tutor</h2>
            <p class="text-xs text-slate-500 mt-0.5">Complete your Personal Info, Background, and Skills to start posting.</p>
          </div>
          <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-3">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-brand-700">1. Personal Information & Profile Photo</h3>
            <div class="bg-white border border-slate-200 rounded-xl p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div class="flex items-center gap-3">
                <img id="tut-signup-avatar-preview" src="${hasAvatar ? pendingSignupTutorAvatar : ''}" alt="Profile preview" class="${hasAvatar ? '' : 'hidden'} w-14 h-14 rounded-full object-cover border border-slate-300 shrink-0" />
                <div id="tut-signup-avatar-placeholder" class="${hasAvatar ? 'hidden' : 'flex'} w-14 h-14 rounded-full bg-brand-100 text-brand-700 items-center justify-center text-xl shrink-0"><i class="fa-solid fa-camera"></i></div>
                <div>
                  <label for="tut-avatar" class="text-xs font-bold text-slate-800 block cursor-pointer">Profile Picture (Optional)</label>
                  <input type="file" id="tut-avatar" accept="image/*" onchange="handleTutorSignupAvatarChange(event)" class="block w-full text-xs text-slate-600 mt-1 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 cursor-pointer" />
                </div>
              </div>
              <button type="button" id="tut-signup-avatar-remove" onclick="clearTutorSignupAvatar()" class="${hasAvatar ? '' : 'hidden'} text-xs font-bold text-rose-600 hover:underline self-start sm:self-center">Remove</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name *</label>
                <input type="text" id="tut-name" required placeholder="Maria Clara" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Age *</label>
                <input type="number" id="tut-age" min="16" max="85" required placeholder="23" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" />
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Address *</label>
                <input type="text" id="tut-address" required placeholder="Cagayan de Oro City" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Contact Number *</label>
                <input type="text" id="tut-contact" required placeholder="0917-987-6543" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" />
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                <input type="email" id="tut-email" required placeholder="tutor@email.com" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password *</label>
                <input type="password" id="tut-password" required placeholder="Create password" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" />
              </div>
            </div>
          </div>

          <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-3">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-brand-700">2. Educational Background</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Highest Education *</label>
                <input type="text" id="tut-education" required placeholder="e.g. College Graduate / 4th Yr Student" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">School / University *</label>
                <input type="text" id="tut-school" required placeholder="e.g. Xavier University / USTP" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" />
              </div>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Course / Degree *</label>
              <input type="text" id="tut-course" required placeholder="e.g. BSEd Mathematics / BSIT" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Tutoring Experience *</label>
              <textarea id="tut-experience" rows="2" required placeholder="Describe your tutoring or teaching experience..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white"></textarea>
            </div>
          </div>

          <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-3">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-brand-700">3. Subjects, Rate & Messenger Link</h3>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">Subjects You Can Teach *</label>
              <div class="flex flex-wrap gap-2">
                ${subjects.map(sub => `
                  <label class="inline-flex items-center gap-1.5 bg-white border border-slate-300 px-3 py-1.5 rounded-xl text-xs font-medium cursor-pointer hover:border-brand-500">
                    <input type="checkbox" name="tut-skills" value="${sub}" class="rounded text-brand-600 focus:ring-brand-500" />
                    <span>${sub}</span>
                  </label>
                `).join('')}
              </div>
              <div class="mt-2.5">
                <label for="tut-custom-subject" class="block text-xs font-semibold text-slate-700 mb-1">Other / Custom Subject</label>
                <input type="text" id="tut-custom-subject" placeholder="e.g., Basic Korean, Music / Guitar" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-brand-500 outline-none" />
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Rate / Hour (₱) *</label>
                <input type="number" id="tut-rate" min="50" required placeholder="150" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Teaching Mode *</label>
                <select id="tut-mode" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                  ${renderTeachingModeOptions('Online Video Call (Face-to-Face Style)')}
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Preferred Location *</label>
                <input type="text" id="tut-location" required placeholder="e.g. CDO Area" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" />
              </div>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Optional Facebook Profile Link</label>
              <input type="url" id="tut-fb" placeholder="https://www.facebook.com/yourprofile" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" />
            </div>
          </div>

          <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-md transition">Complete Tutor Registration</button>
        </form>
      `;
    }

    function switchDashboardTab(tab) {
      activeDashboardTab = tab;
      if (tab === 'profile') pendingEditTutorAvatar = null;
      renderApp();
    }

    function updateStudentFilter(key, value) {
      studentFilters[key] = value;
      renderApp();
    }

    function clearStudentFilters() {
      studentFilters = { search: '', subject: 'All', location: '', maxPrice: '', minRating: '0', mode: 'All' };
      renderApp();
    }

    function renderStudentDashboard(student) {
      const db = getDB();
      const myBookings = db.bookings.filter(b => b.studentId === student.id);
      const myMessagesCount = db.messages.filter(m => m.receiverId === student.id || m.senderId === student.id).length;
      return `
        <div class="space-y-6">
          <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
              <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Find Your Ideal Tutor</h1>
              <p class="text-xs sm:text-sm text-slate-500">Browse verified tutor posts, react/comment, book sessions, or chat directly.</p>
            </div>
            <div class="flex flex-wrap gap-2">
              <button onclick="switchDashboardTab('main')" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition ${activeDashboardTab === 'main' ? 'bg-brand-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'}"><i class="fa-solid fa-magnifying-glass"></i> Browse Tutors</button>
              <button onclick="switchDashboardTab('bookings')" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition ${activeDashboardTab === 'bookings' ? 'bg-brand-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'}"><i class="fa-solid fa-calendar-check"></i> My Bookings <span class="px-1.5 py-0.5 text-[11px] rounded-full ${activeDashboardTab === 'bookings' ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-700'}">${myBookings.length}</span></button>
              <button onclick="switchDashboardTab('messages')" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition ${activeDashboardTab === 'messages' ? 'bg-brand-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'}"><i class="fa-brands fa-facebook-messenger"></i> Messages <span class="px-1.5 py-0.5 text-[11px] rounded-full ${activeDashboardTab === 'messages' ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-700'}">${myMessagesCount}</span></button>
            </div>
          </div>
          ${activeDashboardTab === 'main' ? renderStudentBrowseSection(student, db) : ''}
          ${activeDashboardTab === 'bookings' ? renderStudentBookingsSection(student, db) : ''}
          ${activeDashboardTab === 'messages' ? renderMessengerSection(student, db) : ''}
        </div>
      `;
    }

    function renderStudentBrowseSection(student, db) {
      const baseSubjects = ['Mathematics', 'English', 'Science', 'Filipino', 'Programming / IT', 'Accounting', 'General Subjects'];
      const extraSubjects = new Set();
      db.posts.forEach(p => { if (p.subject && !baseSubjects.includes(p.subject)) extraSubjects.add(p.subject); });
      db.users.forEach(u => {
        if (u.role === 'tutor' && Array.isArray(u.skills)) {
          u.skills.forEach(sk => { if (sk && !baseSubjects.includes(sk)) extraSubjects.add(sk); });
        }
      });

      const filteredPosts = db.posts.filter(post => {
        const tutor = db.users.find(u => u.id === post.tutorId);
        if (!tutor) return false;
        const ratingInfo = getTutorAverageRating(tutor.id, db);
        const searchLower = studentFilters.search.toLowerCase();
        const matchesSearch = !searchLower ||
          post.content.toLowerCase().includes(searchLower) ||
          tutor.fullName.toLowerCase().includes(searchLower) ||
          post.subject.toLowerCase().includes(searchLower) ||
          tutor.course.toLowerCase().includes(searchLower) ||
          post.mode.toLowerCase().includes(searchLower);
        const matchesSubject = studentFilters.subject === 'All' || post.subject === studentFilters.subject || (Array.isArray(tutor.skills) && tutor.skills.includes(studentFilters.subject));
        const matchesLocation = !studentFilters.location || post.location.toLowerCase().includes(studentFilters.location.toLowerCase());
        const matchesPrice = !studentFilters.maxPrice || Number(post.rate) <= Number(studentFilters.maxPrice);
        const matchesMode = studentFilters.mode === 'All' || post.mode === studentFilters.mode || post.mode.toLowerCase().includes(studentFilters.mode.toLowerCase());
        const matchesRating = Number(studentFilters.minRating) === 0 || Number(ratingInfo.avg) >= Number(studentFilters.minRating);
        return matchesSearch && matchesSubject && matchesLocation && matchesPrice && matchesMode && matchesRating;
      });

      return `
        <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-3">
            <div class="lg:col-span-2">
              <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Keyword / Tutor Name</label>
              <input type="text" value="${escapeHTML(studentFilters.search)}" oninput="updateStudentFilter('search', this.value)" placeholder="Search Math, Engr, CDO..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 outline-none" />
            </div>
            <div>
              <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Subject</label>
              <select onchange="updateStudentFilter('subject', this.value)" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white outline-none">
                <option value="All" ${studentFilters.subject === 'All' ? 'selected' : ''}>All Subjects</option>
                ${baseSubjects.map(sub => `<option value="${escapeHTML(sub)}" ${studentFilters.subject === sub ? 'selected' : ''}>${escapeHTML(sub)}</option>`).join('')}
                ${Array.from(extraSubjects).map(sub => `<option value="${escapeHTML(sub)}" ${studentFilters.subject === sub ? 'selected' : ''}>${escapeHTML(sub)}</option>`).join('')}
              </select>
            </div>
            <div>
              <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Teaching Mode</label>
              <select onchange="updateStudentFilter('mode', this.value)" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white outline-none">
                <option value="All" ${studentFilters.mode === 'All' ? 'selected' : ''}>All Modes</option>
                ${TEACHING_MODES.map(m => `<option value="${escapeHTML(m)}" ${studentFilters.mode === m ? 'selected' : ''}>${escapeHTML(m)}</option>`).join('')}
              </select>
            </div>
            <div>
              <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Location</label>
              <input type="text" value="${escapeHTML(studentFilters.location)}" oninput="updateStudentFilter('location', this.value)" placeholder="e.g. CDO" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm outline-none" />
            </div>
            <div>
              <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Max Rate (₱/hr)</label>
              <input type="number" value="${escapeHTML(studentFilters.maxPrice)}" oninput="updateStudentFilter('maxPrice', this.value)" placeholder="e.g. 200" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm outline-none" />
            </div>
            <div>
              <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Min Rating</label>
              <select onchange="updateStudentFilter('minRating', this.value)" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white outline-none">
                <option value="0" ${studentFilters.minRating === '0' ? 'selected' : ''}>Any Rating</option>
                <option value="4.5" ${studentFilters.minRating === '4.5' ? 'selected' : ''}>4.5 ★ & up</option>
                <option value="4" ${studentFilters.minRating === '4' ? 'selected' : ''}>4.0 ★ & up</option>
                <option value="3" ${studentFilters.minRating === '3' ? 'selected' : ''}>3.0 ★ & up</option>
              </select>
            </div>
          </div>
          <div class="flex flex-wrap items-center justify-between gap-2 pt-1 border-t border-slate-100 text-xs">
            <span class="text-slate-500 font-medium">Showing <strong>${filteredPosts.length}</strong> active tutor post(s)</span>
            <button onclick="clearStudentFilters()" class="text-brand-600 hover:text-brand-800 font-semibold">Reset Filters</button>
          </div>
        </div>

        ${filteredPosts.length === 0 ? `
          <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-3">
            <h3 class="font-bold text-slate-800">No Matching Tutor Posts Found</h3>
            <p class="text-sm text-slate-500 max-w-md mx-auto">Try adjusting your filters or create/load posts to view tutors here.</p>
            <button onclick="clearStudentFilters()" class="px-4 py-2 rounded-xl bg-brand-600 text-white text-xs font-bold">Show All Tutors</button>
          </div>
        ` : `
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            ${filteredPosts.map(post => renderTutorPostCard(post, db, student)).join('')}
          </div>
        `}
      `;
    }

    function getReactionCounts(post) {
      const counts = { pink_heart: 0, korean_oppa_like: 0, cute_angry: 0 };
      const reactionsObj = post && post.reactions && typeof post.reactions === 'object' ? post.reactions : {};
      Object.values(reactionsObj).forEach(rKey => {
        if (Object.prototype.hasOwnProperty.call(counts, rKey)) counts[rKey] += 1;
      });
      return counts;
    }

    function togglePostReaction(postId, reactionKey) {
      const user = getCurrentUser();
      if (!user) return;
      if (!POST_REACTIONS.some(r => r.key === reactionKey)) return;
      const db = getDB();
      const post = db.posts.find(p => p.id === postId);
      if (!post) return;
      if (!post.reactions || typeof post.reactions !== 'object') post.reactions = {};
      if (post.reactions[user.id] === reactionKey) delete post.reactions[user.id];
      else post.reactions[user.id] = reactionKey;
      saveDB(db);
      renderApp();
    }

    function handleAddPostComment(e, postId) {
      e.preventDefault();
      const user = getCurrentUser();
      if (!user) return;
      const input = document.getElementById(`comment-input-${postId}`);
      const text = input?.value.trim();
      if (!text) return;
      const db = getDB();
      const post = db.posts.find(p => p.id === postId);
      if (!post) return;
      if (!Array.isArray(post.comments)) post.comments = [];
      post.comments.push({
        id: 'cmt_' + Date.now(),
        authorId: user.id,
        authorName: user.fullName,
        authorRole: user.role,
        text,
        timestamp: new Date().toLocaleDateString() + ' ' + new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
      });
      saveDB(db);
      showToast('Comment posted!', 'success');
      renderApp();
    }

    function renderPostSocialSection(post, db, currentUser) {
      const counts = getReactionCounts(post);
      const userReaction = currentUser && post.reactions ? post.reactions[currentUser.id] : null;
      const comments = Array.isArray(post.comments) ? post.comments : [];
      const totalReactions = counts.pink_heart + counts.korean_oppa_like + counts.cute_angry;

      return `
        <div class="px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 space-y-3">
          <div class="flex items-center justify-between text-[11px] text-slate-500">
            <div class="flex items-center gap-2">
              <span class="inline-flex items-center gap-1">${getReactionBadgeSVG('pink_heart', 16)}<span>${counts.pink_heart}</span></span>
              <span class="inline-flex items-center gap-1">${getReactionBadgeSVG('korean_oppa_like', 16)}<span>${counts.korean_oppa_like}</span></span>
              <span class="inline-flex items-center gap-1">${getReactionBadgeSVG('cute_angry', 16)}<span>${counts.cute_angry}</span></span>
              <span class="font-semibold text-slate-600 ml-1">${totalReactions} reaction${totalReactions === 1 ? '' : 's'}</span>
            </div>
            <span>${comments.length} comment${comments.length === 1 ? '' : 's'}</span>
          </div>
          <div class="flex flex-wrap gap-1.5">
            ${POST_REACTIONS.map(rxn => {
              const isActive = userReaction === rxn.key;
              return `
                <button type="button" onclick="togglePostReaction('${post.id}', '${rxn.key}')" class="reaction-pill inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs border ${isActive ? rxn.activeClasses : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'}" title="${escapeHTML(rxn.label)}">
                  ${getReactionBadgeSVG(rxn.key, 18)}
                  <span class="text-[11px] font-bold">(${counts[rxn.key]})</span>
                </button>
              `;
            }).join('')}
          </div>
          <div class="space-y-2 pt-1">
            ${comments.length > 0 ? `
              <div class="space-y-1.5 max-h-36 overflow-y-auto pr-1">
                ${comments.map(c => `
                  <div class="bg-white border border-slate-200/80 rounded-xl px-3 py-2 text-xs">
                    <div class="flex items-center justify-between gap-2">
                      <span class="font-bold text-slate-800">${escapeHTML(c.authorName)}</span>
                      <span class="text-[10px] text-slate-400">${escapeHTML(c.timestamp)}</span>
                    </div>
                    <p class="text-slate-600 mt-0.5 break-words">${escapeHTML(c.text)}</p>
                  </div>
                `).join('')}
              </div>
            ` : ''}
            <form onsubmit="handleAddPostComment(event, '${post.id}')" class="flex items-center gap-1.5">
              <input type="text" id="comment-input-${post.id}" required placeholder="Write a comment on this post..." class="flex-1 rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs focus:ring-2 focus:ring-brand-500 outline-none" />
              <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition shrink-0">Comment</button>
            </form>
          </div>
        </div>
      `;
    }

    function renderTutorPostCard(post, db, currentUser = null) {
      const tutor = db.users.find(u => u.id === post.tutorId);
      if (!tutor) return '';
      const badge = getTutorBadge(tutor.points);
      const ratingInfo = getTutorAverageRating(tutor.id, db);
      return `
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition flex flex-col justify-between overflow-hidden">
          <div class="p-5 space-y-4">
            <div class="flex items-start justify-between gap-3">
              <div class="flex items-center gap-3">
                ${renderAvatarBadge(tutor, 'w-12 h-12 rounded-2xl text-lg', 'from-brand-600 to-blue-500')}
                <div>
                  <h3 class="font-bold text-slate-900 text-base leading-snug">${escapeHTML(tutor.fullName)}</h3>
                  <p class="text-xs text-slate-500 line-clamp-1">${escapeHTML(tutor.course)}</p>
                  <div class="flex items-center gap-2 mt-1">
                    <span class="inline-flex items-center gap-1 text-[11px] font-bold px-2 py-0.5 rounded-full border ${badge.classes}"><i class="fa-solid ${badge.icon}"></i> ${badge.label}</span>
                    <span class="text-[11px] font-bold text-slate-600">${tutor.points} pts</span>
                  </div>
                </div>
              </div>
              <div class="text-right shrink-0">
                <div class="text-lg font-extrabold text-brand-600">₱${post.rate}<span class="text-xs font-normal text-slate-400">/hr</span></div>
                <div class="text-xs font-bold text-amber-500 flex items-center justify-end gap-1 mt-0.5">
                  <i class="fa-solid fa-star"></i><span>${ratingInfo.count > 0 ? ratingInfo.avg : 'New'}</span><span class="text-slate-400 font-normal">(${ratingInfo.count})</span>
                </div>
              </div>
            </div>
            <div class="bg-slate-50 border border-slate-100 rounded-xl p-3.5 text-sm text-slate-700 leading-relaxed">"${escapeHTML(post.content)}"</div>
            ${post.image ? `<div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-100"><img src="${post.image}" alt="Tutor post attachment" class="w-full max-h-56 object-cover" onerror="this.parentElement.style.display='none';" /></div>` : ''}
            <div class="flex flex-wrap gap-1.5 text-xs">
              <span class="bg-indigo-50 text-indigo-700 font-semibold px-2.5 py-1 rounded-lg">${escapeHTML(post.subject)} (${escapeHTML(post.level)})</span>
              <span class="bg-emerald-50 text-emerald-700 font-semibold px-2.5 py-1 rounded-lg">${escapeHTML(post.mode)}</span>
              <span class="bg-slate-100 text-slate-700 font-medium px-2.5 py-1 rounded-lg">${escapeHTML(post.location)}</span>
            </div>
            <div class="text-xs text-slate-500 border-t border-slate-100 pt-3 space-y-1">
              <div><strong class="text-slate-700">School:</strong> ${escapeHTML(tutor.school)}</div>
              <div><strong class="text-slate-700">Skills:</strong> ${tutor.skills.map(s => escapeHTML(s)).join(', ')}</div>
            </div>
          </div>
          ${renderPostSocialSection(post, db, currentUser)}
          <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center gap-2">
            <button onclick="openTutorDetailModal('${tutor.id}', '${post.id}')" class="flex-1 py-2.5 px-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition shadow-sm flex items-center justify-center gap-1.5"><i class="fa-solid fa-eye"></i> View Profile & Book</button>
            <button onclick="startChatWithUser('${tutor.id}')" title="In-App Messenger" class="py-2.5 px-3 rounded-xl bg-white border border-slate-300 hover:bg-indigo-50 hover:text-brand-600 text-slate-700 text-xs font-bold transition"><i class="fa-brands fa-facebook-messenger"></i></button>
            ${tutor.fbLink ? `<a href="${escapeHTML(tutor.fbLink)}" target="_blank" rel="noopener noreferrer" title="Chat on Facebook" class="py-2.5 px-3 rounded-xl bg-[#1877F2] hover:bg-blue-700 text-white text-xs font-bold transition"><i class="fa-brands fa-facebook-f"></i></a>` : ''}
          </div>
        </div>
      `;
    }

    function openTutorDetailModal(tutorId, postId = null) {
      const db = getDB();
      const currentUser = getCurrentUser();
      const tutor = db.users.find(u => u.id === tutorId);
      if (!tutor) return;
      const post = postId ? db.posts.find(p => p.id === postId) : db.posts.find(p => p.tutorId === tutorId);
      const badge = getTutorBadge(tutor.points);
      const ratingInfo = getTutorAverageRating(tutor.id, db);
      const reviews = db.ratings.filter(r => r.tutorId === tutor.id).reverse();

      const content = document.getElementById('tutor-detail-content');
      content.innerHTML = `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-200">
          <div class="flex items-center gap-4">
            ${renderAvatarBadge(tutor, 'w-16 h-16 rounded-2xl text-2xl', 'from-brand-600 to-blue-600')}
            <div>
              <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-xl font-extrabold text-slate-900">${escapeHTML(tutor.fullName)}</h2>
                <span class="inline-flex items-center gap-1 text-xs font-bold px-2.5 py-0.5 rounded-full border ${badge.classes}"><i class="fa-solid ${badge.icon}"></i> ${badge.label} (${tutor.points} pts)</span>
              </div>
              <p class="text-sm text-slate-600 mt-0.5">${escapeHTML(tutor.education)} • ${escapeHTML(tutor.school)}</p>
              <div class="flex items-center gap-3 mt-1 text-xs text-slate-500">
                <span>${escapeHTML(tutor.location)}</span>
                <span class="text-amber-500 font-bold">★ ${ratingInfo.count > 0 ? `${ratingInfo.avg} (${ratingInfo.count} reviews)` : 'No ratings yet'}</span>
              </div>
            </div>
          </div>
          <div class="flex flex-wrap gap-2">
            <button onclick="closeModal('tutor-detail-modal'); startChatWithUser('${tutor.id}')" class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold">Message in System</button>
            ${currentUser && currentUser.role === 'student' ? `<button onclick="openReportModal('${tutor.id}', '${escapeHTML(tutor.fullName)}')" class="px-3 py-2 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold" title="Report Account"><i class="fa-solid fa-flag"></i></button>` : ''}
          </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 space-y-2 text-sm">
            <h4 class="font-bold text-slate-900">Educational Background</h4>
            <p class="text-xs text-slate-600"><strong>Degree / Course:</strong> ${escapeHTML(tutor.course)}</p>
            <p class="text-xs text-slate-600"><strong>School:</strong> ${escapeHTML(tutor.school)}</p>
            <p class="text-xs text-slate-600"><strong>Experience:</strong> ${escapeHTML(tutor.experience)}</p>
          </div>
          <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 space-y-2 text-sm">
            <h4 class="font-bold text-slate-900">Skills & Tutoring Details</h4>
            <p class="text-xs text-slate-600"><strong>Hourly Rate:</strong> <span class="text-brand-700 font-extrabold text-sm">₱${post ? post.rate : tutor.rate}/hour</span></p>
            <p class="text-xs text-slate-600"><strong>Mode:</strong> ${escapeHTML(post ? post.mode : tutor.mode)}</p>
            <div class="flex flex-wrap gap-1.5 pt-1">${tutor.skills.map(s => `<span class="bg-white border border-slate-300 px-2.5 py-0.5 rounded-lg text-xs font-semibold text-slate-700">${escapeHTML(s)}</span>`).join('')}</div>
          </div>
        </div>
        ${currentUser && currentUser.role === 'student' ? `
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
            <form onsubmit="handleBookTutor(event, '${tutor.id}')" class="bg-indigo-50/70 border border-indigo-200 rounded-2xl p-4 space-y-3">
              <h4 class="font-bold text-indigo-950 text-sm">Book a Tutoring Session</h4>
              <div class="grid grid-cols-2 gap-2.5">
                <div>
                  <label class="block text-[11px] font-bold text-slate-700 mb-1">Subject *</label>
                  <select id="book-subject" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">${tutor.skills.map(s => `<option value="${escapeHTML(s)}">${escapeHTML(s)}</option>`).join('')}</select>
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-slate-700 mb-1">Session Mode *</label>
                  <select id="book-mode" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white"><option value="Online">Online</option><option value="Face-to-Face">Face-to-Face</option></select>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-2.5">
                <div><label class="block text-[11px] font-bold text-slate-700 mb-1">Date *</label><input type="date" id="book-date" required value="2026-12-12" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white" /></div>
                <div><label class="block text-[11px] font-bold text-slate-700 mb-1">Time *</label><input type="time" id="book-time" required value="15:00" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white" /></div>
              </div>
              <div><label class="block text-[11px] font-bold text-slate-700 mb-1">Topic / Notes</label><input type="text" id="book-notes" placeholder="e.g. Grade 9 Algebra review" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white" /></div>
              <button type="submit" class="w-full py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-sm transition">Confirm Booking Request</button>
            </form>
            <form onsubmit="handleRateTutor(event, '${tutor.id}')" class="bg-amber-50/70 border border-amber-200 rounded-2xl p-4 space-y-3">
              <h4 class="font-bold text-amber-950 text-sm">Rate & Review After Session</h4>
              <p class="text-[11px] text-amber-800">5★ = +10 pts | 4★ = +7 pts | 3★ = +5 pts | 2★ = +2 pts | 1★ = 0 pts</p>
              <div>
                <input type="hidden" id="rate-stars-val" value="5" />
                <div class="flex items-center gap-2" id="star-selector">
                  ${[1, 2, 3, 4, 5].map(num => `<button type="button" onclick="selectStarRating(${num})" data-star="${num}" class="star-btn text-2xl text-amber-400 focus:outline-none"><i class="fa-solid fa-star"></i></button>`).join('')}
                  <span id="star-points-preview" class="text-xs font-bold text-amber-700 ml-2">5 Stars (+10 Points)</span>
                </div>
              </div>
              <div><label class="block text-[11px] font-bold text-slate-700 mb-1">Your Feedback Comment *</label><textarea id="rate-comment" rows="2" required placeholder="Share your feedback..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white"></textarea></div>
              <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shadow-sm transition">Submit Rating & Award Points</button>
            </form>
          </div>
        ` : ''}
        <div class="space-y-3 pt-2 border-t border-slate-200">
          <h4 class="font-bold text-slate-900 text-sm">Student Reviews (${reviews.length})</h4>
          ${reviews.length === 0 ? `<p class="text-xs text-slate-500 italic">No reviews submitted yet.</p>` : `<div class="space-y-2.5 max-h-48 overflow-y-auto pr-1">${reviews.map(r => `<div class="bg-slate-50 rounded-xl p-3 border border-slate-200 text-xs"><div class="flex items-center justify-between"><span class="font-bold text-slate-800">${escapeHTML(r.studentName)}</span><span class="text-amber-500 font-bold">${'★'.repeat(r.stars)} (+${r.pointsEarned} pts)</span></div><p class="text-slate-600 mt-1">${escapeHTML(r.comment)}</p></div>`).join('')}</div>`}
        </div>
      `;
      openModal('tutor-detail-modal');
    }

    function selectStarRating(stars) {
      document.getElementById('rate-stars-val').value = stars;
      const pts = getPointsForStars(stars);
      document.getElementById('star-points-preview').textContent = `${stars} Star${stars > 1 ? 's' : ''} (+${pts} Points)`;
      document.querySelectorAll('#star-selector button').forEach(btn => {
        const s = Number(btn.getAttribute('data-star'));
        btn.classList.toggle('text-amber-400', s <= stars);
        btn.classList.toggle('text-slate-300', s > stars);
      });
    }

    function handleBookTutor(e, tutorId) {
      e.preventDefault();
      const student = getCurrentUser();
      if (!student || student.role !== 'student') return;
      const db = getDB();
      db.bookings.unshift({
        id: 'book_' + Date.now(),
        tutorId,
        studentId: student.id,
        studentName: student.fullName,
        subject: document.getElementById('book-subject').value,
        mode: document.getElementById('book-mode').value,
        date: document.getElementById('book-date').value,
        time: document.getElementById('book-time').value,
        notes: document.getElementById('book-notes').value.trim(),
        status: 'Pending'
      });
      saveDB(db);
      closeModal('tutor-detail-modal');
      showToast('Tutoring session booked & saved!', 'success');
      activeDashboardTab = 'bookings';
      renderApp();
    }

    function handleRateTutor(e, tutorId) {
      e.preventDefault();
      const student = getCurrentUser();
      if (!student || student.role !== 'student') return;
      const stars = Number(document.getElementById('rate-stars-val').value);
      const comment = document.getElementById('rate-comment').value.trim();
      const pointsEarned = getPointsForStars(stars);
      const db = getDB();
      const tutor = db.users.find(u => u.id === tutorId);
      if (!tutor) return;
      db.ratings.push({ id: 'rat_' + Date.now(), tutorId, studentId: student.id, studentName: student.fullName, stars, pointsEarned, comment, date: new Date().toISOString().split('T')[0] });
      tutor.points = (Number(tutor.points) || 0) + pointsEarned;
      saveDB(db);
      showToast(`Rated ${stars}★! +${pointsEarned} pts saved.`, 'success');
      openTutorDetailModal(tutorId);
      renderApp();
    }

    function renderStudentBookingsSection(student, db) {
      const bookings = db.bookings.filter(b => b.studentId === student.id);
      return `
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
          <h2 class="text-lg font-extrabold text-slate-900">My Tutoring Bookings (${bookings.length})</h2>
          ${bookings.length === 0 ? `<p class="text-sm text-slate-500 py-8 text-center">No bookings yet.</p>` : `<div class="grid grid-cols-1 md:grid-cols-2 gap-4">${bookings.map(b => {
            const tutor = db.users.find(u => u.id === b.tutorId);
            return `<div class="border border-slate-200 rounded-2xl p-4 bg-slate-50/50 space-y-2"><div class="flex justify-between"><span class="font-bold text-slate-900">${tutor ? escapeHTML(tutor.fullName) : 'Tutor'}</span><span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-slate-200">${b.status}</span></div><p class="text-xs text-slate-600"><strong>Subject:</strong> ${escapeHTML(b.subject)} (${escapeHTML(b.mode)})</p><p class="text-xs text-slate-600"><strong>Schedule:</strong> ${b.date} at ${b.time}</p></div>`;
          }).join('')}</div>`}
        </div>
      `;
    }

    function renderTutorDashboard(tutor) {
      const db = getDB();
      const freshTutor = db.users.find(u => u.id === tutor.id) || tutor;
      const badge = getTutorBadge(freshTutor.points);
      const ratingInfo = getTutorAverageRating(freshTutor.id, db);
      const myPosts = db.posts.filter(p => p.tutorId === freshTutor.id);
      const myBookings = db.bookings.filter(b => b.tutorId === freshTutor.id);
      const myReviews = db.ratings.filter(r => r.tutorId === freshTutor.id);

      return `
        <div class="space-y-6">
          <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="flex items-start sm:items-center gap-4">
              ${renderAvatarBadge(freshTutor, 'w-16 h-16 rounded-2xl text-2xl', 'from-brand-600 to-purple-600')}
              <div>
                <div class="flex flex-wrap items-center gap-2">
                  <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">${escapeHTML(freshTutor.fullName)}</h1>
                  <span class="inline-flex items-center gap-1.5 text-xs font-extrabold px-3 py-1 rounded-full border ${badge.classes}"><i class="fa-solid ${badge.icon}"></i> ${badge.label}</span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">${escapeHTML(freshTutor.education)} • ${escapeHTML(freshTutor.school)}</p>
                <div class="flex flex-wrap items-center gap-3 mt-2 text-xs">
                  <span class="bg-brand-50 text-brand-700 font-bold px-2.5 py-1 rounded-lg">${freshTutor.points} Total Points (${badge.nextText})</span>
                  <span class="bg-amber-50 text-amber-700 font-bold px-2.5 py-1 rounded-lg">★ ${ratingInfo.count > 0 ? `${ratingInfo.avg} Avg (${ratingInfo.count} Reviews)` : 'No Ratings Yet'}</span>
                </div>
              </div>
            </div>
            <div class="flex flex-wrap gap-2">
              <button onclick="switchDashboardTab('main')" class="px-3.5 py-2.5 rounded-xl text-xs font-bold ${activeDashboardTab === 'main' ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-700'}">My Posts (${myPosts.length})</button>
              <button onclick="switchDashboardTab('bookings')" class="px-3.5 py-2.5 rounded-xl text-xs font-bold ${activeDashboardTab === 'bookings' ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-700'}">Bookings (${myBookings.length})</button>
              <button onclick="switchDashboardTab('messages')" class="px-3.5 py-2.5 rounded-xl text-xs font-bold ${activeDashboardTab === 'messages' ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-700'}">Messenger</button>
              <button onclick="switchDashboardTab('profile')" class="px-3.5 py-2.5 rounded-xl text-xs font-bold ${activeDashboardTab === 'profile' ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-700'}">Edit Profile</button>
            </div>
          </div>
          ${activeDashboardTab === 'main' ? renderTutorPostsSection(freshTutor, myPosts, myReviews, db) : ''}
          ${activeDashboardTab === 'bookings' ? renderTutorBookingsSection(myBookings) : ''}
          ${activeDashboardTab === 'messages' ? renderMessengerSection(freshTutor, db) : ''}
          ${activeDashboardTab === 'profile' ? renderTutorProfileEditSection(freshTutor) : ''}
        </div>
      `;
    }

    function renderTutorPostsSection(tutor, myPosts, myReviews, db) {
      return `
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-8 space-y-4">
            <div class="flex items-center justify-between">
              <h2 class="text-lg font-extrabold text-slate-900">My Tutoring Availability Posts</h2>
              <button onclick="openCreatePostModal()" class="px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs sm:text-sm font-bold shadow-sm">+ Create New Post</button>
            </div>
            ${myPosts.length === 0 ? `<div class="bg-white rounded-2xl border border-slate-200 p-10 text-center space-y-3"><p class="text-sm text-slate-500">No tutoring posts yet.</p><button onclick="openCreatePostModal()" class="px-4 py-2 rounded-xl bg-brand-600 text-white text-xs font-bold">Create Your First Post</button></div>` : `<div class="space-y-4">${myPosts.map(post => `
              <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 space-y-3">
                  <div class="flex items-start justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="bg-indigo-50 text-indigo-700 font-bold text-xs px-2.5 py-1 rounded-lg">${escapeHTML(post.subject)} • ${escapeHTML(post.level)}</span>
                      <span class="bg-emerald-50 text-emerald-700 font-bold text-xs px-2.5 py-1 rounded-lg">₱${post.rate}/hr</span>
                      <span class="bg-slate-100 text-slate-700 font-medium text-xs px-2.5 py-1 rounded-lg">${escapeHTML(post.mode)} • ${escapeHTML(post.location)}</span>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                      <button onclick="openEditPostModal('${post.id}')" class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold">Update</button>
                      <button onclick="confirmDeletePost('${post.id}')" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold">Delete</button>
                    </div>
                  </div>
                  <p class="text-sm text-slate-800 bg-slate-50 p-3.5 rounded-xl border border-slate-100">"${escapeHTML(post.content)}"</p>
                  ${post.image ? `<div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-100"><img src="${post.image}" alt="Post attachment" class="w-full max-h-60 object-cover" /></div>` : ''}
                </div>
                ${renderPostSocialSection(post, db, tutor)}
              </div>
            `).join('')}</div>`}
          </div>
          <div class="lg:col-span-4 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-3">
              <h3 class="font-extrabold text-slate-900 text-base">Received Ratings (${myReviews.length})</h3>
              ${myReviews.length === 0 ? `<p class="text-xs text-slate-400 italic text-center py-4">No ratings yet.</p>` : myReviews.slice().reverse().map(r => `<div class="p-3 rounded-xl border border-slate-200 text-xs space-y-1"><div class="flex justify-between"><span class="font-bold">${escapeHTML(r.studentName)}</span><span class="text-emerald-700 font-bold">+${r.pointsEarned} pts</span></div><div class="text-amber-500">${'★'.repeat(r.stars)}</div><p class="text-slate-600">"${escapeHTML(r.comment)}"</p></div>`).join('')}
            </div>
          </div>
        </div>
      `;
    }

    function setPostModalImagePreview(dataUrl) {
      const hiddenInput = document.getElementById('post-image-data');
      const previewWrap = document.getElementById('post-image-preview-wrap');
      const previewImg = document.getElementById('post-image-preview');
      const removeBtn = document.getElementById('post-image-remove-btn');
      if (hiddenInput) hiddenInput.value = dataUrl || '';
      if (dataUrl) {
        if (previewImg) previewImg.src = dataUrl;
        previewWrap?.classList.remove('hidden');
        removeBtn?.classList.remove('hidden');
      } else {
        if (previewImg) previewImg.src = '';
        previewWrap?.classList.add('hidden');
        removeBtn?.classList.add('hidden');
      }
    }

    async function handlePostImageFileChange(event) {
      try {
        const file = event.target.files && event.target.files[0];
        if (!file) return;
        const dataUrl = await readImageFileAsDataURL(file);
        setPostModalImagePreview(dataUrl);
      } catch (err) {
        showToast(err.message || 'Unable to load post image.', 'error');
        event.target.value = '';
      }
    }

    function clearPostImageInput() {
      const fileInput = document.getElementById('post-image-file');
      if (fileInput) fileInput.value = '';
      setPostModalImagePreview('');
    }

    function openCreatePostModal() {
      const tutor = getCurrentUser();
      document.getElementById('post-modal-title').textContent = 'Create Tutoring Post';
      document.getElementById('post-id').value = '';
      document.getElementById('post-content').value = '';
      document.getElementById('post-level').value = 'Grade 7 - 10';
      document.getElementById('post-rate').value = tutor?.rate || 150;
      document.getElementById('post-location').value = tutor?.location || 'Pagadian City Area';
      const fileInput = document.getElementById('post-image-file');
      if (fileInput) fileInput.value = '';
      setPostModalImagePreview('');
      openModal('post-form-modal');
    }

    function openEditPostModal(postId) {
      const db = getDB();
      const post = db.posts.find(p => p.id === postId);
      if (!post) return;
      document.getElementById('post-modal-title').textContent = 'Update Tutoring Post';
      document.getElementById('post-id').value = post.id;
      document.getElementById('post-content').value = post.content;
      document.getElementById('post-subject').value = post.subject;
      document.getElementById('post-level').value = post.level;
      document.getElementById('post-rate').value = post.rate;
      document.getElementById('post-mode').value = post.mode;
      document.getElementById('post-location').value = post.location;
      const fileInput = document.getElementById('post-image-file');
      if (fileInput) fileInput.value = '';
      setPostModalImagePreview(post.image || '');
      openModal('post-form-modal');
    }

    function handleSavePost(e) {
      e.preventDefault();
      const tutor = getCurrentUser();
      if (!tutor || tutor.role !== 'tutor') return;
      const db = getDB();
      const postId = document.getElementById('post-id').value;
      const postData = {
        content: document.getElementById('post-content').value.trim(),
        subject: document.getElementById('post-subject').value,
        level: document.getElementById('post-level').value.trim(),
        rate: Number(document.getElementById('post-rate').value),
        mode: document.getElementById('post-mode').value,
        location: document.getElementById('post-location').value.trim(),
        image: document.getElementById('post-image-data').value || ''
      };
            fetch('save_post.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(postData)
      })
      .then(res => res.json())
      .then(response => console.log('MySQL Response:', response))
      .catch(err => console.error('MySQL Error:', err));

      if (postId) {
        const idx = db.posts.findIndex(p => p.id === postId && p.tutorId === tutor.id);
        if (idx !== -1) db.posts[idx] = { ...db.posts[idx], ...postData };
        showToast('Tutoring post updated & synced!', 'success');
      } else {
        db.posts.unshift({
          id: 'post_' + Date.now(),
          tutorId: tutor.id,
          ...postData,
          reactions: {},
          comments: [],
          createdAt: new Date().toLocaleDateString() + ' ' + new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
        });
        showToast('Tutoring post published & synced!', 'success');
      }
      saveDB(db);
      closeModal('post-form-modal');
      renderApp();
    }

    function confirmDeletePost(postId) {
      showConfirmDialog('Delete Tutoring Post?', 'This post will be permanently deleted.', () => {
        const db = getDB();
        db.posts = db.posts.filter(p => p.id !== postId);
        saveDB(db);
        showToast('Post deleted.', 'info');
        renderApp();
      });
    }

    function renderTutorBookingsSection(bookings) {
      return `
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
          <h2 class="text-lg font-extrabold text-slate-900">Student Session Bookings (${bookings.length})</h2>
          ${bookings.length === 0 ? `<p class="text-sm text-slate-500 text-center py-8">No bookings yet.</p>` : `<div class="grid grid-cols-1 md:grid-cols-2 gap-4">${bookings.map(b => `
            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50/60 space-y-2">
              <div class="flex justify-between"><span class="font-bold text-slate-900">${escapeHTML(b.studentName)}</span><span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-slate-200">${b.status}</span></div>
              <p class="text-xs text-slate-600"><strong>Subject:</strong> ${escapeHTML(b.subject)} (${escapeHTML(b.mode)})</p>
              <p class="text-xs text-slate-600"><strong>Schedule:</strong> ${b.date} at ${b.time}</p>
              <div class="flex gap-2 pt-2">
                ${b.status === 'Pending' ? `<button onclick="updateBookingStatus('${b.id}', 'Accepted')" class="px-3 py-1.5 rounded-xl bg-blue-600 text-white text-xs font-bold">Accept</button>` : ''}
                ${b.status !== 'Completed' ? `<button onclick="updateBookingStatus('${b.id}', 'Completed')" class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-bold">Complete</button>` : ''}
              </div>
            </div>
          `).join('')}</div>`}
        </div>
      `;
    }

    function updateBookingStatus(bookingId, newStatus) {
      const db = getDB();
      const b = db.bookings.find(item => item.id === bookingId);
      if (b) { b.status = newStatus; saveDB(db); showToast(`Booking ${newStatus}!`, 'success'); renderApp(); }
    }

    function renderTutorProfileEditSection(tutor) {
      return `
        <form onsubmit="handleUpdateTutorProfile(event)" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 max-w-2xl">
          <h2 class="text-lg font-extrabold text-slate-900">Update Tutor Profile</h2>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Full Name *</label><input type="text" id="edit-tut-name" value="${escapeHTML(tutor.fullName)}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" /></div>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Contact Number *</label><input type="text" id="edit-tut-contact" value="${escapeHTML(tutor.contact)}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" /></div>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Hourly Rate (₱) *</label><input type="number" id="edit-tut-rate" value="${tutor.rate}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" /></div>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Location *</label><input type="text" id="edit-tut-location" value="${escapeHTML(tutor.location)}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" /></div>
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm">Save Changes</button>
        </form>
      `;
    }

    function handleUpdateTutorProfile(e) {
      e.preventDefault();
      const current = getCurrentUser();
      const db = getDB();
      const tutor = db.users.find(u => u.id === current.id);
      if (!tutor) return;
      tutor.fullName = document.getElementById('edit-tut-name').value.trim();
      tutor.contact = document.getElementById('edit-tut-contact').value.trim();
      tutor.rate = Number(document.getElementById('edit-tut-rate').value);
      tutor.location = document.getElementById('edit-tut-location').value.trim();
      saveDB(db);
      showToast('Profile updated & synced!', 'success');
      renderApp();
    }

    function startChatWithUser(partnerId) { activeChatPartnerId = partnerId; activeDashboardTab = 'messages'; renderApp(); }
    function selectChatPartner(partnerId) { activeChatPartnerId = partnerId; renderApp(); }

    function renderMessengerSection(currentUser, db) {
      const oppositeRole = currentUser.role === 'student' ? 'tutor' : 'student';
      const contacts = db.users.filter(u => u.role === oppositeRole);
      if (!activeChatPartnerId && contacts.length > 0) activeChatPartnerId = contacts[0].id;
      const activePartner = db.users.find(u => u.id === activeChatPartnerId);
      const thread = activePartner ? db.messages.filter(m =>
        (m.senderId === currentUser.id && m.receiverId === activePartner.id) ||
        (m.senderId === activePartner.id && m.receiverId === currentUser.id)
      ) : [];

      return `
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12 min-h-[420px]">
          <div class="md:col-span-4 border-b md:border-b-0 md:border-r border-slate-200 bg-slate-50">
            <div class="p-4 border-b border-slate-200 font-extrabold text-slate-900 text-sm">Chats</div>
            <div class="divide-y divide-slate-200/70">
              ${contacts.map(c => `<button onclick="selectChatPartner('${c.id}')" class="w-full text-left p-3.5 flex items-center gap-3 ${c.id === activeChatPartnerId ? 'bg-indigo-50 border-l-4 border-brand-600' : 'hover:bg-slate-100'}">${renderAvatarBadge(c, 'w-9 h-9 rounded-full text-xs')}<div class="font-bold text-sm text-slate-900 truncate">${escapeHTML(c.fullName)}</div></button>`).join('')}
            </div>
          </div>
          <div class="md:col-span-8 flex flex-col justify-between">
            ${activePartner ? `
              <div class="p-4 border-b border-slate-200 font-bold text-sm text-slate-900">${escapeHTML(activePartner.fullName)}</div>
              <div class="p-4 space-y-2.5 overflow-y-auto max-h-72 flex-1 bg-slate-50/50">
                ${thread.map(msg => {
                  const isMine = msg.senderId === currentUser.id;
                  return `<div class="flex flex-col ${isMine ? 'items-end' : 'items-start'}"><div class="px-4 py-2 rounded-2xl text-sm ${isMine ? 'bg-brand-600 text-white' : 'bg-white border border-slate-200 text-slate-800'}">${escapeHTML(msg.text)}</div><span class="text-[10px] text-slate-400 mt-0.5">${msg.timestamp}</span></div>`;
                }).join('')}
              </div>
              <form onsubmit="handleSendMessage(event, '${activePartner.id}')" class="p-3 border-t border-slate-200 flex gap-2">
                <input type="text" id="chat-input" required placeholder="Type your message..." class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm outline-none" />
                <button type="submit" class="px-4 py-2 rounded-xl bg-brand-600 text-white font-bold text-sm">Send</button>
              </form>
            ` : `<div class="p-8 text-center text-sm text-slate-500 my-auto">Select a contact to chat.</div>`}
          </div>
        </div>
      `;
    }

    function handleSendMessage(e, receiverId) {
      e.preventDefault();
      const sender = getCurrentUser();
      const input = document.getElementById('chat-input');
      const text = input?.value.trim();
      if (!sender || !text) return;
      const db = getDB();
      db.messages.push({ id: 'msg_' + Date.now(), senderId: sender.id, receiverId, text, timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) });
      saveDB(db);
      renderApp();
    }

    function renderAdminDashboard(admin) {
      const db = getDB();
      const tutors = db.users.filter(u => u.role === 'tutor');
      const students = db.users.filter(u => u.role === 'student');
      return `
        <div class="space-y-6">
          <div class="bg-slate-900 text-white rounded-2xl p-6 shadow-md">
            <h1 class="text-2xl font-extrabold">Admin Management Dashboard</h1>
            <p class="text-xs text-slate-300 mt-1">Tutors: ${tutors.length} • Students: ${students.length} • Posts: ${db.posts.length}</p>
          </div>
          <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3">
            <h2 class="text-lg font-extrabold text-slate-900">Registered Users (${tutors.length + students.length})</h2>
            ${[...tutors, ...students].map(u => `<div class="flex items-center justify-between py-2 border-b border-slate-100 text-sm"><div><strong>${escapeHTML(u.fullName)}</strong> <span class="text-xs text-slate-500">(${u.role} • ${escapeHTML(u.email)})</span></div><button onclick="adminDeleteUser('${u.id}')" class="px-3 py-1 rounded-lg bg-rose-50 text-rose-600 text-xs font-bold">Delete</button></div>`).join('')}
          </div>
        </div>
      `;
    }

    function openReportModal(targetId, targetName) {
      document.getElementById('report-target-id').value = targetId;
      document.getElementById('report-target-name').textContent = targetName;
      document.getElementById('report-details').value = '';
      openModal('report-modal');
    }

    function handleSubmitReport(e) {
      e.preventDefault();
      const reporter = getCurrentUser();
      if (!reporter) return;
           fetch('api.php?action=report', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          reportedUserName: document.getElementById('report-target-name').textContent,
          reason: document.getElementById('report-reason').value,
          details: document.getElementById('report-details').value.trim()
        })
      }).catch(err => console.error('MySQL Report Error:', err));

      const db = getDB();
      db.reports.unshift({
        id: 'rep_' + Date.now(),
        reporterId: reporter.id,
        reporterName: reporter.fullName,
        reportedUserId: document.getElementById('report-target-id').value,
        reportedUserName: document.getElementById('report-target-name').textContent,
        reason: document.getElementById('report-reason').value,
        details: document.getElementById('report-details').value.trim(),
        status: 'Pending',
        date: new Date().toISOString().split('T')[0]
      });
      saveDB(db);
      closeModal('report-modal');
      showToast('Report submitted & synced!', 'success');
    }

    function adminDeleteUser(userId) {
      showConfirmDialog('Delete User Account?', 'This will permanently delete this user and their posts.', () => {
        const db = getDB();
        db.users = db.users.filter(u => u.id !== userId);
        db.posts = db.posts.filter(p => p.tutorId !== userId);
        saveDB(db);
        showToast('Account deleted.', 'success');
        renderApp();
      });
    }

    function escapeHTML(str) {
      if (str === null || str === undefined) return '';
      return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    window.addEventListener('DOMContentLoaded', () => {
      renderApp();
    });
  </script>
</body>
</html>