# Contract Files Cleanup Cron Job

This document describes the automatic cleanup system for contract files in the WordPress uploads directory.

## Overview

The system automatically deletes contract files older than 3 months from the `/wp-content/uploads/contracts/` directory. This helps maintain disk space and ensures compliance with data retention policies.

## Implementation

### Files Modified
- `wp-content/themes/mitfilmex/inc/api-functions.php` - Added cleanup functionality

### Key Functions

#### 1. `schedule_contract_files_cleanup()`
- Automatically schedules the cleanup cron job to run daily
- Runs when WordPress loads (`wp` hook)
- Only schedules if not already scheduled

#### 2. `cleanup_old_contract_files_function()`
- Main cleanup function that runs via cron
- Deletes files older than 3 months based on file modification time
- Includes comprehensive error handling and logging
- Safety checks for directory existence

#### 3. `manual_cleanup_old_contract_files()`
- Allows manual execution of cleanup for testing/admin purposes
- Requires `manage_options` capability

#### 4. `unschedule_contract_files_cleanup()`
- Utility function to remove the scheduled cron job

### Admin Interface

A management interface is available at **Tools > Contract Files Cleanup** in the WordPress admin, providing:

- **Directory Information**: Shows contracts directory path, file count, and files ready for cleanup
- **Cron Job Status**: Displays next scheduled run time and allows manual management
- **Manual Cleanup**: Button to run cleanup immediately for testing
- **How It Works**: Documentation of the process

## Configuration

### Cleanup Schedule
- **Frequency**: Daily
- **Retention Period**: 3 months
- **File Age Calculation**: Based on file modification time (`filemtime()`)

### Directory Path
```
/wp-content/uploads/contracts/
```

### Supported File Types
The cleanup works on all file types in the contracts directory, including:
- PDF files
- Image files (PNG, JPG, JPEG)
- Any other file types uploaded through the contract form

## Logging

All cleanup activities are logged to the WordPress error log with detailed information:

- Files successfully deleted (with timestamps)
- Errors encountered during deletion
- Summary statistics (files deleted, errors)
- Directory existence checks

### Example Log Entries
```
Contract files cleanup: Deleted old file - example_contract_123.pdf (created: 2024-01-15 10:30:25)
Contract files cleanup completed: 15 files deleted, 0 errors
```

## Safety Features

1. **Directory Validation**: Checks if contracts directory exists before processing
2. **File Type Verification**: Only processes actual files (skips directories)
3. **Permission Checks**: Manual cleanup requires admin privileges
4. **Comprehensive Logging**: All actions are logged for audit purposes
5. **Error Handling**: Graceful handling of file access errors

## Testing

### Manual Testing
1. Go to **Tools > Contract Files Cleanup** in WordPress admin
2. View current file statistics
3. Click "Run Manual Cleanup" to test the functionality
4. Check error logs for detailed results

### Cron Job Testing
1. Use WordPress cron testing tools or plugins
2. Check the next scheduled run time in the admin interface
3. Monitor error logs for automated cleanup results

## Troubleshooting

### Common Issues

**Cron job not running**
- Check if WordPress cron is properly configured
- Verify the cron job is scheduled in the admin interface
- Use a cron management plugin to debug

**Files not being deleted**
- Check file permissions on the contracts directory
- Verify error logs for specific error messages
- Ensure the web server has write permissions

**Directory not found**
- Verify the contracts directory exists at `/wp-content/uploads/contracts/`
- Check if uploads directory path has been customized

### Debug Commands

Check scheduled cron jobs:
```php
wp_get_schedules(); // List available schedules
wp_next_scheduled('cleanup_old_contract_files'); // Check next run time
```

## Maintenance

### Modifying Retention Period
To change the 3-month retention period, modify line 711 in `api-functions.php`:
```php
$cutoff_date = strtotime('-3 months'); // Change to desired period
```

### Changing Schedule Frequency
To modify the daily schedule, change line 687:
```php
wp_schedule_event(time(), 'daily', 'cleanup_old_contract_files'); // Change 'daily' to desired frequency
```

Available frequencies: `hourly`, `twicedaily`, `daily`, `weekly`

## Security Considerations

- Admin interface requires `manage_options` capability
- Nonce verification for all admin actions
- File deletion is irreversible - ensure proper backups
- Logging provides audit trail for compliance

## Installation Notes

The cleanup system is automatically activated when the theme is loaded. No additional installation steps are required.

To disable the system:
1. Comment out the `add_action('wp', 'schedule_contract_files_cleanup');` line
2. Use the admin interface to unschedule the existing cron job

## Version History

- **v1.0** (2025-01-20): Initial implementation with daily cleanup, 3-month retention, admin interface, and comprehensive logging
