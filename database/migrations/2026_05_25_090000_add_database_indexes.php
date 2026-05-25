<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add indexes for performance optimization
        
        Schema::table('devices', function (Blueprint $table) {
            if (!Schema::hasColumn('devices', 'device_code')) {
                $table->index('device_code');
            }
        });

        Schema::table('sensors', function (Blueprint $table) {
            if (!Schema::hasColumn('sensors', 'device_id')) {
                $table->index('device_id');
            }
            if (!Schema::hasColumn('sensors', 'sensor_type')) {
                $table->index('sensor_type');
            }
        });

        Schema::table('sensor_readings', function (Blueprint $table) {
            if (!Schema::hasColumn('sensor_readings', 'sensor_id')) {
                $table->index('sensor_id');
            }
            if (!Schema::hasColumn('sensor_readings', 'recorded_at')) {
                $table->index('recorded_at');
            }
        });

        Schema::table('alerts', function (Blueprint $table) {
            if (!Schema::hasColumn('alerts', 'sensor_id')) {
                $table->index('sensor_id');
            }
            if (!Schema::hasColumn('alerts', 'is_resolved')) {
                $table->index('is_resolved');
            }
            if (!Schema::hasColumn('alerts', 'is_read')) {
                $table->index('is_read');
            }
        });

        Schema::table('relays', function (Blueprint $table) {
            if (!Schema::hasColumn('relays', 'device_id')) {
                $table->index('device_id');
            }
        });

        Schema::table('relay_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('relay_logs', 'relay_id')) {
                $table->index('relay_id');
            }
            if (!Schema::hasColumn('relay_logs', 'action_time')) {
                $table->index('action_time');
            }
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('activity_logs', 'user_id')) {
                $table->index('user_id');
            }
            if (!Schema::hasColumn('activity_logs', 'activity_time')) {
                $table->index('activity_time');
            }
            if (!Schema::hasColumn('activity_logs', 'activity')) {
                $table->index('activity');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop all indexes
        Schema::table('devices', function (Blueprint $table) {
            $table->dropIndex('devices_device_code_index');
        });

        Schema::table('sensors', function (Blueprint $table) {
            $table->dropIndex('sensors_device_id_index');
            $table->dropIndex('sensors_sensor_type_index');
        });

        Schema::table('sensor_readings', function (Blueprint $table) {
            $table->dropIndex('sensor_readings_sensor_id_index');
            $table->dropIndex('sensor_readings_recorded_at_index');
        });

        Schema::table('alerts', function (Blueprint $table) {
            $table->dropIndex('alerts_sensor_id_index');
            $table->dropIndex('alerts_is_resolved_index');
            $table->dropIndex('alerts_is_read_index');
        });

        Schema::table('relays', function (Blueprint $table) {
            $table->dropIndex('relays_device_id_index');
        });

        Schema::table('relay_logs', function (Blueprint $table) {
            $table->dropIndex('relay_logs_relay_id_index');
            $table->dropIndex('relay_logs_action_time_index');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex('activity_logs_user_id_index');
            $table->dropIndex('activity_logs_activity_time_index');
            $table->dropIndex('activity_logs_activity_index');
        });
    }
};
