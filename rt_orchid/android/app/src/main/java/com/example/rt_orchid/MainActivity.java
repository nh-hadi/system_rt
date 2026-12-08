package com.example.rt_orchid;

import android.Manifest;
import android.content.Context;
import android.content.pm.PackageManager;
import android.location.Location;
import android.location.LocationListener;
import android.location.LocationManager;
import android.os.Bundle;
import android.os.Looper;
import android.telephony.SubscriptionInfo;
import android.telephony.SubscriptionManager;
import android.telephony.TelephonyManager;
import androidx.annotation.NonNull;
import androidx.core.app.ActivityCompat;

import io.flutter.embedding.android.FlutterActivity;
import io.flutter.embedding.engine.FlutterEngine;
import io.flutter.plugin.common.EventChannel;
import io.flutter.plugin.common.MethodChannel;

import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public class MainActivity extends FlutterActivity {
    private static final String CHANNEL = "security.system/hardware";
    private static final String GPS_STREAM_CHANNEL = "security.system/gps_stream";
    private static final int PERMISSION_REQ_CODE = 999;
    private LocationListener activeGpsListener;

    @Override
    public void configureFlutterEngine(@NonNull FlutterEngine flutterEngine) {
        super.configureFlutterEngine(flutterEngine);

        new MethodChannel(flutterEngine.getDartExecutor().getBinaryMessenger(), CHANNEL)
            .setMethodCallHandler((call, result) -> {
                if (call.method.equals("requestPermissions")) {
                    requestHardwarePermissions();
                    result.success(true);
                } else if (call.method.equals("getSimInfo")) {
                    result.success(readSimCardData());
                } else {
                    result.notImplemented();
                }
            });

        new EventChannel(flutterEngine.getDartExecutor().getBinaryMessenger(), GPS_STREAM_CHANNEL)
            .setStreamHandler(new EventChannel.StreamHandler() {
                @Override
                public void onListen(Object arguments, EventChannel.EventSink events) {
                    LocationManager lm = (LocationManager) getSystemService(Context.LOCATION_SERVICE);

                    if (ActivityCompat.checkSelfPermission(MainActivity.this, Manifest.permission.ACCESS_FINE_LOCATION) != PackageManager.PERMISSION_GRANTED) {
                        events.error("NO_PERM", "Izin GPS belum disetujui", null);
                        return;
                    }

                    // 1. KIRIM TITIK AWAL LANGSUNG SAAT LAYAR DIBUKA (Agar tidak stuck 'Mencari Satelit')
                    Location initialLoc = lm.getLastKnownLocation(LocationManager.GPS_PROVIDER);
                    if (initialLoc == null) {
                        initialLoc = lm.getLastKnownLocation(LocationManager.NETWORK_PROVIDER);
                    }
                    if (initialLoc != null) {
                        events.success(buildLocationMap(initialLoc, "LOKASI AWAL"));
                    }

                    // 2. LISTENER AKTIF: LANGSUNG UPDATE JIKA BERGERAK ATAU SATELIT MENGUNCI
                    activeGpsListener = new LocationListener() {
                        @Override
                        public void onLocationChanged(@NonNull Location location) {
                            events.success(buildLocationMap(location, location.getProvider().toUpperCase() + " (LIVE)"));
                        }
                        @Override public void onStatusChanged(String provider, int status, Bundle extras) {}
                        @Override public void onProviderEnabled(@NonNull String provider) {}
                        @Override public void onProviderDisabled(@NonNull String provider) {}
                    };

                    try {
                        // Pasang GPS & Network sekaligus agar instan keluar di dalam maupun luar ruangan
                        if (lm.isProviderEnabled(LocationManager.GPS_PROVIDER)) {
                            lm.requestLocationUpdates(LocationManager.GPS_PROVIDER, 1000, 0, activeGpsListener, Looper.getMainLooper());
                        }
                        if (lm.isProviderEnabled(LocationManager.NETWORK_PROVIDER)) {
                            lm.requestLocationUpdates(LocationManager.NETWORK_PROVIDER, 1000, 0, activeGpsListener, Looper.getMainLooper());
                        }
                    } catch (Exception ignored) {}
                }

                @Override
                public void onCancel(Object arguments) {
                    if (activeGpsListener != null) {
                        LocationManager lm = (LocationManager) getSystemService(Context.LOCATION_SERVICE);
                        lm.removeUpdates(activeGpsListener);
                        activeGpsListener = null;
                    }
                }
            });
    }

    private Map<String, Object> buildLocationMap(Location location, String providerTag) {
        Map<String, Object> map = new HashMap<>();
        map.put("latitude", location.getLatitude());
        map.put("longitude", location.getLongitude());
        map.put("accuracy", String.format("%.1f meter", location.getAccuracy()));
        map.put("speed", String.format("%.1f m/s", location.getSpeed()));
        map.put("altitude", String.format("%.1f m", location.getAltitude()));
        map.put("provider", providerTag);
        return map;
    }

    private void requestHardwarePermissions() {
        ActivityCompat.requestPermissions(this, new String[]{
            Manifest.permission.ACCESS_FINE_LOCATION,
            Manifest.permission.ACCESS_COARSE_LOCATION,
            Manifest.permission.READ_PHONE_STATE
        }, PERMISSION_REQ_CODE);
    }

    private Map<String, Object> readSimCardData() {
        Map<String, Object> data = new HashMap<>();
        TelephonyManager tm = (TelephonyManager) getSystemService(Context.TELEPHONY_SERVICE);

        data.put("operator", tm.getNetworkOperatorName().isEmpty() ? "Tidak Ada Jaringan" : tm.getNetworkOperatorName());
        data.put("simOperator", tm.getSimOperatorName().isEmpty() ? "Tidak Terdeteksi" : tm.getSimOperatorName());
        data.put("countryIso", tm.getSimCountryIso().isEmpty() ? "ID" : tm.getSimCountryIso().toUpperCase());
        data.put("networkCode", tm.getNetworkOperator());

        if (ActivityCompat.checkSelfPermission(this, Manifest.permission.READ_PHONE_STATE) == PackageManager.PERMISSION_GRANTED) {
            SubscriptionManager sm = (SubscriptionManager) getSystemService(Context.TELEPHONY_SUBSCRIPTION_SERVICE);
            List<SubscriptionInfo> subList = sm.getActiveSubscriptionInfoList();
            List<Map<String, String>> slots = new ArrayList<>();

            if (subList != null && !subList.isEmpty()) {
                for (SubscriptionInfo info : subList) {
                    Map<String, String> item = new HashMap<>();
                    item.put("slotIndex", "Slot " + (info.getSimSlotIndex() + 1));
                    item.put("carrierName", info.getCarrierName() != null ? info.getCarrierName().toString() : "SIM");
                    item.put("subId", "SubID #" + info.getSubscriptionId());
                    item.put("country", info.getCountryIso().toUpperCase());
                    slots.add(item);
                }
            }
            data.put("cards", slots);
        } else {
            data.put("error", "Izin telepon belum diizinkan");
        }

        return data;
    }
}
