package com.gwesports.app;

import android.app.Activity;
import android.content.Intent;
import android.graphics.Color;
import android.graphics.Typeface;
import android.net.ConnectivityManager;
import android.net.NetworkCapabilities;
import android.net.NetworkInfo;
import android.net.Uri;
import android.os.Build;
import android.os.Bundle;
import android.view.Gravity;
import android.view.View;
import android.view.ViewGroup;
import android.webkit.CookieManager;
import android.webkit.ValueCallback;
import android.webkit.WebSettings;
import android.webkit.WebView;
import android.widget.Button;
import android.widget.FrameLayout;
import android.widget.ImageView;
import android.widget.LinearLayout;
import android.widget.ProgressBar;
import android.widget.TextView;
import android.widget.Toast;

public class MainActivity extends Activity {
    private static final int FILE_CHOOSER_CODE = 1001;
    private WebView web;
    private View splash;
    private View offline;
    private boolean firstLoadDone = false;
    private boolean mainFrameFailed = false;
    private ValueCallback<Uri[]> filePathCallback;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);

        web = new WebView(this);
        FrameLayout root = new FrameLayout(this);
        root.setBackgroundColor(Color.parseColor("#131314"));
        root.addView(web, new FrameLayout.LayoutParams(
                ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.MATCH_PARENT));
        splash = buildSplash();
        root.addView(splash, new FrameLayout.LayoutParams(
                ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.MATCH_PARENT));
        offline = buildOffline();
        offline.setVisibility(View.GONE);
        root.addView(offline, new FrameLayout.LayoutParams(
                ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.MATCH_PARENT));
        setContentView(root);

        WebSettings s = web.getSettings();
        s.setJavaScriptEnabled(true);
        s.setDomStorageEnabled(true);
        s.setLoadWithOverviewMode(true);
        s.setUseWideViewPort(true);
        s.setJavaScriptCanOpenWindowsAutomatically(true);
        s.setSupportMultipleWindows(true);
        s.setMixedContentMode(WebSettings.MIXED_CONTENT_ALWAYS_ALLOW);
        s.setTextZoom(100);
        // APK scroll fixes: no pinch/double-tap zoom (breaks touch scroll when scaled),
        // no overscroll glow fighting the page's own scrolling
        s.setSupportZoom(false);
        s.setBuiltInZoomControls(false);
        s.setDisplayZoomControls(false);
        web.setOverScrollMode(android.view.View.OVER_SCROLL_NEVER);

        CookieManager.getInstance().setAcceptCookie(true);
        CookieManager.getInstance().setAcceptThirdPartyCookies(web, true);

        web.setInitialScale(0);
        web.addJavascriptInterface(new GWNativeBridge(), "GWNative");
        requestNotifPermission();
        initPush();
        web.setWebViewClient(new GWWebViewClient(new GWWebViewClient.Listener() {
            @Override
            public void onPageStarted() {
                if (!firstLoadDone && !mainFrameFailed) {
                    splash.setVisibility(View.VISIBLE);
                }
            }

            @Override
            public void onMainFrameError() {
                mainFrameFailed = true;
                runOnUiThread(new Runnable() {
                    @Override
                    public void run() {
                        splash.setVisibility(View.GONE);
                        offline.setVisibility(View.VISIBLE);
                        web.stopLoading();
                    }
                });
            }

            @Override
            public void onPageSettled(boolean failed) {
                if (failed) {
                    mainFrameFailed = true;
                    splash.setVisibility(View.GONE);
                    offline.setVisibility(View.VISIBLE);
                } else {
                    firstLoadDone = true;
                    mainFrameFailed = false;
                    splash.setVisibility(View.GONE);
                    offline.setVisibility(View.GONE);
                }
            }
        }));
        web.setWebChromeClient(new GWWebChromeClient(this));
        web.loadUrl(getString(R.string.app_url));
    }

    private void requestNotifPermission() {
        try {
            if (Build.VERSION.SDK_INT >= 33) {
                requestPermissions(new String[]{"android.permission.POST_NOTIFICATIONS"}, 2001);
            }
        } catch (Exception ignored) {}
    }

    private void initPush() {
        try {
            com.google.firebase.messaging.FirebaseMessaging.getInstance().getToken()
                .addOnSuccessListener(token -> GWPush.saveToken(MainActivity.this, token))
                .addOnFailureListener(e -> {});
        } catch (Throwable ignored) {}
    }

    private View buildSplash() {
        LinearLayout box = new LinearLayout(this);
        box.setOrientation(LinearLayout.VERTICAL);
        box.setGravity(Gravity.CENTER);
        box.setBackgroundColor(Color.parseColor("#131314"));

        ImageView logo = new ImageView(this);
        logo.setImageResource(R.mipmap.ic_launcher);
        int px = (int) (110 * getResources().getDisplayMetrics().density);
        LinearLayout.LayoutParams lp = new LinearLayout.LayoutParams(px, px);
        lp.bottomMargin = (int) (18 * getResources().getDisplayMetrics().density);
        logo.setLayoutParams(lp);

        TextView name = new TextView(this);
        name.setText("GW eSPORTS");
        name.setTextColor(Color.WHITE);
        name.setTypeface(Typeface.DEFAULT_BOLD);
        name.setTextSize(24);
        name.setLetterSpacing(0.12f);
        name.setGravity(Gravity.CENTER);

        ProgressBar pb = new ProgressBar(this);
        LinearLayout.LayoutParams pbLp = new LinearLayout.LayoutParams(
                ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        pbLp.topMargin = (int) (26 * getResources().getDisplayMetrics().density);
        pb.setLayoutParams(pbLp);

        box.addView(logo);
        box.addView(name);
        box.addView(pb);
        return box;
    }

    private View buildOffline() {
        final float d = getResources().getDisplayMetrics().density;
        LinearLayout box = new LinearLayout(this);
        box.setOrientation(LinearLayout.VERTICAL);
        box.setGravity(Gravity.CENTER);
        box.setBackgroundColor(Color.parseColor("#131314"));

        TextView icon = new TextView(this);
        icon.setText("\uD83D\uDCF6"); // antenna with waves
        icon.setTextSize(52);
        icon.setGravity(Gravity.CENTER);

        TextView title = new TextView(this);
        title.setText("NO NETWORK");
        title.setTextColor(Color.WHITE);
        title.setTypeface(Typeface.DEFAULT_BOLD);
        title.setTextSize(22);
        title.setLetterSpacing(0.15f);
        title.setGravity(Gravity.CENTER);
        LinearLayout.LayoutParams tlp = new LinearLayout.LayoutParams(
                ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        tlp.topMargin = (int) (14 * d);
        title.setLayoutParams(tlp);

        TextView sub = new TextView(this);
        sub.setText("No internet connection\nTap Retry to try again");
        sub.setTextColor(Color.parseColor("#9aa0a6"));
        sub.setTextSize(14);
        sub.setGravity(Gravity.CENTER);
        sub.setLineSpacing(0, 1.2f);
        LinearLayout.LayoutParams slp = new LinearLayout.LayoutParams(
                ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        slp.topMargin = (int) (10 * d);
        sub.setLayoutParams(slp);

        Button retry = new Button(this);
        retry.setText("RETRY");
        retry.setTextColor(Color.WHITE);
        retry.setTypeface(Typeface.DEFAULT_BOLD);
        retry.setTextSize(15);
        retry.setAllCaps(true);
        retry.setBackgroundTintList(android.content.res.ColorStateList.valueOf(Color.parseColor("#e10111")));
        retry.setLetterSpacing(0.15f);
        LinearLayout.LayoutParams rlp = new LinearLayout.LayoutParams(
                (int) (170 * d), (int) (52 * d));
        rlp.topMargin = (int) (26 * d);
        retry.setLayoutParams(rlp);
        retry.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                if (isOnline()) {
                    offline.setVisibility(View.GONE);
                    if (!firstLoadDone) splash.setVisibility(View.VISIBLE);
                    mainFrameFailed = false;
                    web.reload();
                } else {
                    Toast.makeText(MainActivity.this,
                            "Still no internet connection", Toast.LENGTH_SHORT).show();
                }
            }
        });

        box.addView(icon);
        box.addView(title);
        box.addView(sub);
        box.addView(retry);
        return box;
    }

    private boolean isOnline() {
        try {
            ConnectivityManager cm = (ConnectivityManager) getSystemService(CONNECTIVITY_SERVICE);
            if (cm == null) return false;
            if (Build.VERSION.SDK_INT >= 23) {
                android.net.Network n = cm.getActiveNetwork();
                if (n == null) return false;
                NetworkCapabilities caps = cm.getNetworkCapabilities(n);
                return caps != null
                        && caps.hasCapability(NetworkCapabilities.NET_CAPABILITY_INTERNET)
                        && caps.hasCapability(NetworkCapabilities.NET_CAPABILITY_VALIDATED);
            }
            NetworkInfo ni = cm.getActiveNetworkInfo();
            return ni != null && ni.isConnected();
        } catch (Exception e) {
            return false;
        }
    }

    /** Called by GWWebChromeClient.onShowFileChooser for <input type="file"> */
    public boolean startFileChooser(ValueCallback<Uri[]> callback) {
        if (filePathCallback != null) {
            try { filePathCallback.onReceiveValue(null); } catch (Exception ignored) {}
        }
        filePathCallback = callback;
        try {
            Intent intent = new Intent(Intent.ACTION_GET_CONTENT);
            intent.addCategory(Intent.CATEGORY_OPENABLE);
            intent.setType("image/*");
            startActivityForResult(
                    Intent.createChooser(intent, "Select payment screenshot"),
                    FILE_CHOOSER_CODE);
            return true;
        } catch (Exception e) {
            filePathCallback = null;
            return false;
        }
    }

    @Override
    protected void onActivityResult(int requestCode, int resultCode, Intent data) {
        if (requestCode == FILE_CHOOSER_CODE && filePathCallback != null) {
            Uri[] results = null;
            if (resultCode == RESULT_OK && data != null && data.getData() != null) {
                results = new Uri[]{ data.getData() };
            }
            try {
                filePathCallback.onReceiveValue(results);
            } catch (Exception ignored) {}
            filePathCallback = null;
        } else {
            super.onActivityResult(requestCode, resultCode, data);
        }
    }

    @Override
    public void onBackPressed() {
        if (web != null && web.canGoBack()) web.goBack();
        else super.onBackPressed();
    }
}
