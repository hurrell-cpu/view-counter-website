<?php
/**
 * Hero dashboard preview mockup.
 * @package ViewCounterTheme
 */
?>
<!-- Dashboard Preview -->
    <div class="hero-preview">
      <div class="hero-preview-window">
        <div class="window-bar">
          <div class="window-dot"></div>
          <div class="window-dot"></div>
          <div class="window-dot"></div>
          <div class="window-url">yoursite.com/wp-admin → View Counter</div>
        </div>
        <div class="dashboard-mock">
          <div class="dash-sidebar">
            <div class="dash-sidebar-brand">
              <svg width="24" height="24" viewBox="0 0 48 48" fill="none"><rect x="2" y="2" width="44" height="44" rx="12" fill="url(#sideGrad)"/><path d="M15 30 L20 22 L25 26 L33 16" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/><circle cx="33" cy="16" r="3" fill="white" opacity="0.9"/><defs><linearGradient id="sideGrad" x1="0" y1="0" x2="48" y2="48"><stop offset="0%" stop-color="#8b2fc6"/><stop offset="100%" stop-color="#5b21b6"/></linearGradient></defs></svg>
              <span>View<span class="vc-text">Counter</span></span>
            </div>
            <div class="dash-sidebar-item active">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
              Dashboard
            </div>
            <div class="dash-sidebar-item">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
              Reports
            </div>
            <div class="dash-sidebar-item">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9"/></svg>
              Settings
            </div>
            <div class="dash-sidebar-item">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"/><path d="M12 12v9"/><path d="m8 17 4 4 4-4"/></svg>
              Import
            </div>
          </div>
          <div class="dash-main">
            <div class="dash-header">
              <h3>Dashboard</h3>
              <div class="dash-date-pill">Last 30 days</div>
            </div>
            <div class="dash-stats">
              <div class="dash-stat">
                <div class="dash-stat-label">Total Views</div>
                <div class="dash-stat-value">12,847</div>
                <div class="dash-stat-change">↑ 12.4%</div>
              </div>
              <div class="dash-stat">
                <div class="dash-stat-label">Today</div>
                <div class="dash-stat-value">341</div>
                <div class="dash-stat-change">↑ 8.2%</div>
              </div>
              <div class="dash-stat">
                <div class="dash-stat-label">Avg / Day</div>
                <div class="dash-stat-value">428</div>
                <div class="dash-stat-change">↑ 3.1%</div>
              </div>
              <div class="dash-stat">
                <div class="dash-stat-label">Top Post</div>
                <div class="dash-stat-value">2,143</div>
                <div class="dash-stat-change down">↓ 1.8%</div>
              </div>
            </div>
            <div class="dash-chart">
              <div class="dash-chart-title">Views Over Time</div>
              <svg class="chart-svg" viewBox="0 0 600 100" preserveAspectRatio="none">
                <defs>
                  <linearGradient id="chartFill" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#8b2fc6" stop-opacity="0.15"/>
                    <stop offset="100%" stop-color="#8b2fc6" stop-opacity="0"/>
                  </linearGradient>
                </defs>
                <path d="M0,80 C30,75 60,60 100,55 S160,65 200,45 S280,30 320,35 S380,20 420,25 S480,15 520,20 S570,10 600,8 L600,100 L0,100 Z" fill="url(#chartFill)"/>
                <path d="M0,80 C30,75 60,60 100,55 S160,65 200,45 S280,30 320,35 S380,20 420,25 S480,15 520,20 S570,10 600,8" fill="none" stroke="#8b2fc6" stroke-width="2.5" stroke-linecap="round"/>
                <circle cx="600" cy="8" r="4" fill="#8b2fc6"/>
              </svg>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>