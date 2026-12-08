package com.zaramella.znfclink;

import android.app.Activity;
import android.app.Application;
import android.os.Bundle;

/**
 * Riaccende la trasmissione ogni volta che l'app torna in primo piano.
 * Rif. docs/ANALISI.md, UC-001, regola RB-06.
 */
public class App extends Application implements Application.ActivityLifecycleCallbacks {

    private int started;
    private boolean configChange;

    @Override
    public void onCreate() {
        super.onCreate();
        registerActivityLifecycleCallbacks(this);
    }

    @Override
    public void onActivityStarted(Activity activity) {
        if (started == 0 && !configChange) {
            TxState.txNow = true;
        }
        started++;
        configChange = false;
    }

    @Override
    public void onActivityStopped(Activity activity) {
        started = Math.max(0, started - 1);
        configChange = activity.isChangingConfigurations();
    }

    @Override
    public void onActivityCreated(Activity activity, Bundle savedInstanceState) {
    }

    @Override
    public void onActivityResumed(Activity activity) {
    }

    @Override
    public void onActivityPaused(Activity activity) {
    }

    @Override
    public void onActivitySaveInstanceState(Activity activity, Bundle outState) {
    }

    @Override
    public void onActivityDestroyed(Activity activity) {
    }
}
