package com.gwesports.app;

import android.app.Notification;
import android.app.NotificationChannel;
import android.app.NotificationManager;
import android.app.PendingIntent;
import android.content.Context;
import android.content.Intent;
import android.os.Build;

import com.google.firebase.messaging.FirebaseMessagingService;
import com.google.firebase.messaging.RemoteMessage;

/**
 * Receives FCM pushes. When the app is killed or in background, Google Play
 * services shows notification payloads automatically; data-only payloads and
 * foreground cases are handled here.
 */
public class GWFirebaseMessagingService extends FirebaseMessagingService {

    public static final String CHANNEL_ID = "gw_push";

    @Override
    public void onNewToken(String token) {
        GWPush.saveToken(this, token);
    }

    @Override
    public void onMessageReceived(RemoteMessage message) {
        // Notification payloads are auto-displayed by the system when the app
        // is backgrounded/killed. Show here only for data-only / foreground.
        if (message.getNotification() != null && isAppInForeground()) return;
        String title = message.getData() != null ? message.getData().get("title") : null;
        String body = message.getData() != null ? message.getData().get("body") : null;
        if (body == null && message.getNotification() != null) {
            body = message.getNotification().getBody();
            if (title == null) title = message.getNotification().getTitle();
        }
        if (body == null) return;
        show(title == null ? "GW eSports" : title, body);
    }

    private boolean isAppInForeground() {
        android.app.ActivityManager.RunningAppProcessInfo info =
                new android.app.ActivityManager.RunningAppProcessInfo();
        android.app.ActivityManager.getMyMemoryState(info);
        return info.importance <= android.app.ActivityManager.RunningAppProcessInfo.IMPORTANCE_FOREGROUND;
    }

    private void show(String title, String body) {
        try {
            NotificationManager nm = (NotificationManager) getSystemService(Context.NOTIFICATION_SERVICE);
            if (Build.VERSION.SDK_INT >= 26) {
                NotificationChannel ch = new NotificationChannel(CHANNEL_ID,
                        "Tournament updates", NotificationManager.IMPORTANCE_HIGH);
                ch.setDescription("Tournament and match notifications");
                nm.createNotificationChannel(ch);
            }
            Intent launch = new Intent(this, MainActivity.class);
            launch.setFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TOP);
            PendingIntent pi = PendingIntent.getActivity(this, 0, launch,
                    PendingIntent.FLAG_UPDATE_CURRENT | PendingIntent.FLAG_IMMUTABLE);

            Notification.Builder b = (Build.VERSION.SDK_INT >= 26)
                    ? new Notification.Builder(this, CHANNEL_ID)
                    : new Notification.Builder(this);
            b.setSmallIcon(android.R.drawable.ic_dialog_info)
                    .setContentTitle(title)
                    .setContentText(body)
                    .setStyle(new Notification.BigTextStyle().bigText(body))
                    .setAutoCancel(true)
                    .setContentIntent(pi);
            if (Build.VERSION.SDK_INT < 26) {
                b.setPriority(Notification.PRIORITY_HIGH);
            }
            nm.notify((int) System.currentTimeMillis(), b.build());
        } catch (Exception ignored) {}
    }
}
