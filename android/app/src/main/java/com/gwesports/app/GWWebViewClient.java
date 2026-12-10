package com.gwesports.app;

import android.content.Intent;
import android.graphics.Bitmap;
import android.net.Uri;
import android.webkit.WebResourceError;
import android.webkit.WebResourceRequest;
import android.webkit.WebView;
import android.webkit.WebViewClient;

public class GWWebViewClient extends WebViewClient {

    public interface Listener {
        void onPageStarted();
        void onMainFrameError();
        void onPageSettled(boolean failed);
    }

    private final Listener listener;
    private boolean mainFrameFailed = false;

    public GWWebViewClient(Listener listener) {
        this.listener = listener;
    }

    @Override
    public boolean shouldOverrideUrlLoading(WebView view, String url) {
        if (url == null || url.startsWith("http")) return false;
        try {
            Intent intent;
            if (url.startsWith("intent:")) {
                intent = Intent.parseUri(url, Intent.URI_INTENT_SCHEME);
            } else {
                intent = new Intent(Intent.ACTION_VIEW, Uri.parse(url));
            }
            intent.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK);
            view.getContext().startActivity(intent);
        } catch (Exception ignored) {
        }
        return true;
    }

    @Override
    public void onPageStarted(WebView view, String url, Bitmap favicon) {
        if (listener != null) listener.onPageStarted();
    }

    @Override
    public void onPageFinished(WebView view, String url) {
        if (listener != null) listener.onPageSettled(mainFrameFailed);
        mainFrameFailed = false;
    }

    @Override
    public void onReceivedError(WebView view, WebResourceRequest request, WebResourceError error) {
        if (request != null && request.isForMainFrame()) {
            mainFrameFailed = true;
            if (listener != null) listener.onMainFrameError();
        }
    }

    @Override
    public void onReceivedError(WebView view, int errorCode, String description, String failingUrl) {
        // Legacy callback (API < 23): treat as main-frame failure only when the failing
        // URL is the page the WebView is currently showing.
        if (failingUrl != null && view.getUrl() != null && failingUrl.equals(view.getUrl())) {
            mainFrameFailed = true;
            if (listener != null) listener.onMainFrameError();
        }
    }

    @Override
    public void onReceivedHttpError(WebView view, WebResourceRequest request, android.webkit.WebResourceResponse errorResponse) {
        if (request != null && request.isForMainFrame()) {
            mainFrameFailed = true;
            if (listener != null) listener.onMainFrameError();
        }
    }
}
