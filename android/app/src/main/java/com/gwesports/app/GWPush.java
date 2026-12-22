package com.gwesports.app;

import android.content.Context;
import android.content.SharedPreferences;

import java.io.OutputStream;
import java.net.HttpURLConnection;
import java.net.URL;
import java.nio.charset.StandardCharsets;

/**
 * Push helper: keeps the current FCM token and uploads it to the RTDB at
 * fcmTokens/{uid} so the admin panel can send pushes to this device.
 * Auth token (optional) is supplied by the WebView bridge (GWNative.setAuth).
 */
public final class GWPush {
    private static final String DB_BASE =
            "https://gw-esports-559b3-default-rtdb.asia-southeast1.firebasedatabase.app";
    private static final String PREFS = "gw_push_prefs";
    private static final String KEY_TOKEN = "fcm_token";

    private static String pendingToken = null;
    private static String uid = null;
    private static String idToken = null;

    private GWPush() {}

    /** Called from the WebView bridge when the user logs in / token refreshes. */
    public static void setAuth(String userUid, String authIdToken) {
        uid = (userUid == null || userUid.trim().isEmpty()) ? null : userUid.trim();
        idToken = (authIdToken == null || authIdToken.trim().isEmpty()) ? null : authIdToken.trim();
        if (uid != null && pendingToken != null) {
            uploadAsync(pendingToken);
        }
    }

    /** Called when FCM issues/refreshes a registration token. */
    public static void saveToken(Context c, String token) {
        if (token == null || token.trim().isEmpty()) return;
        pendingToken = token.trim();
        try {
            c.getSharedPreferences(PREFS, Context.MODE_PRIVATE)
                    .edit().putString(KEY_TOKEN, pendingToken).apply();
        } catch (Exception ignored) {}
        if (uid != null) uploadAsync(pendingToken);
    }

    public static String savedToken(Context c) {
        try {
            return c.getSharedPreferences(PREFS, Context.MODE_PRIVATE).getString(KEY_TOKEN, null);
        } catch (Exception e) { return null; }
    }

    private static void uploadAsync(final String token) {
        final String user = uid;
        if (user == null || user.trim().isEmpty()) return;
        new Thread(new Runnable() {
            @Override public void run() {
                HttpURLConnection conn = null;
                try {
                    String body = "{\"token\":\"" + token.replace("\"", "")
                            + "\",\"updatedAt\":" + System.currentTimeMillis() + "}";
                    String auth = (idToken != null) ? ("?auth=" + idToken) : "";
                    URL url = new URL(DB_BASE + "/fcmTokens/" + user + ".json" + auth);
                    conn = (HttpURLConnection) url.openConnection();
                    conn.setRequestMethod("PUT");
                    conn.setRequestProperty("Content-Type", "application/json");
                    conn.setDoOutput(true);
                    conn.setConnectTimeout(15000);
                    conn.setReadTimeout(15000);
                    OutputStream os = conn.getOutputStream();
                    os.write(body.getBytes(StandardCharsets.UTF_8));
                    os.flush();
                    os.close();
                    conn.getResponseCode(); // fire and forget
                } catch (Exception ignored) {
                } finally {
                    if (conn != null) try { conn.disconnect(); } catch (Exception ignored) {}
                }
            }
        }).start();
    }
}
