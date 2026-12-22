package com.gwesports.app;

import android.webkit.JavascriptInterface;

/**
 * Bridge exposed to the WebView as window.GWNative.
 * The web app calls GWNative.setAuth(uid, idToken) after Firebase login so
 * the FCM token can be uploaded to fcmTokens/{uid}.
 */
public class GWNativeBridge {

    @JavascriptInterface
    public void setAuth(final String uid, final String idToken) {
        try {
            GWPush.setAuth(uid, idToken);
        } catch (Exception ignored) {}
    }
}
