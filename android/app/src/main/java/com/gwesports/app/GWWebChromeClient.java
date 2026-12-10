package com.gwesports.app;

import android.app.Dialog;
import android.net.Uri;
import android.os.Message;
import android.webkit.CookieManager;
import android.webkit.ValueCallback;
import android.webkit.WebChromeClient;
import android.webkit.WebSettings;
import android.webkit.WebView;

public class GWWebChromeClient extends WebChromeClient {
    private final MainActivity activity;
    private Dialog popupDialog;

    public GWWebChromeClient(MainActivity activity) {
        this.activity = activity;
    }

    @Override
    public boolean onCreateWindow(WebView view, boolean isDialog, boolean isUserGesture, Message resultMsg) {
        WebView popup = new WebView(view.getContext());
        WebSettings s = popup.getSettings();
        s.setJavaScriptEnabled(true);
        s.setDomStorageEnabled(true);
        s.setJavaScriptCanOpenWindowsAutomatically(true);
        s.setSupportMultipleWindows(true);
        CookieManager.getInstance().setAcceptThirdPartyCookies(popup, true);
        popup.setWebViewClient(new GWWebViewClient(null));
        popup.setWebChromeClient(this);

        Dialog d = new Dialog(view.getContext());
        popupDialog = d;
        d.setContentView(popup);
        d.getWindow().setLayout(-1, -1);
        d.setCanceledOnTouchOutside(true);
        d.show();

        ((WebView.WebViewTransport) resultMsg.obj).setWebView(popup);
        resultMsg.sendToTarget();
        return true;
    }

    @Override
    public boolean onShowFileChooser(WebView webView, ValueCallback<Uri[]> filePathCallback,
                                     FileChooserParams fileChooserParams) {
        if (activity != null) {
            return activity.startFileChooser(filePathCallback);
        }
        return false;
    }

    @Override
    public void onCloseWindow(WebView window) {
        if (popupDialog != null) {
            try {
                popupDialog.dismiss();
            } catch (Exception ignored) {
            }
            popupDialog = null;
        }
        super.onCloseWindow(window);
    }
}
