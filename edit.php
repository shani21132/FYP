<?php
session_start();
require_once 'connection.php';
// error_reporting(0);
// ini_set('display_errors', 0);

// [Previous code remains the same until the user management section...]

// Handle AJAX requests for getting data (ADD THIS SECTION)
if (isset($_GET['ajax']) && $_GET['ajax'] === 'get_data') {
    $type = $_GET['type'];
    $id = (int)$_GET['id'];
    
    switch($type) {
        case 'user':
            $result = $conn->query("SELECT id, username, email, role, status FROM users WHERE id = $id");
            if ($result->num_rows > 0) {
                echo json_encode($result->fetch_assoc());
            }
            break;
        case 'location':
            $result = $conn->query("SELECT * FROM locations WHERE id = $id");
            if ($result->num_rows > 0) {
                echo json_encode($result->fetch_assoc());
            }
            break;
        case 'employee':
            $result = $conn->query("SELECT * FROM employees WHERE id = $id");
            if ($result->num_rows > 0) {
                echo json_encode($result->fetch_assoc());
            }
            break;
        case 'trip':
            $result = $conn->query("SELECT * FROM trips WHERE id = $id");
            if ($result->num_rows > 0) {
                echo json_encode($result->fetch_assoc());
            }
            break;
    }
    exit();
}

// [Rest of the PHP code remains the same...]
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Head section remains the same... -->
</head>
<body>
    <!-- All HTML content remains the same until the JavaScript section... -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Charts initialization remains the same...
        });
        
        function refreshAnalytics() {
            location.reload();
        }
        
        function exportUserReport() {
            window.location.href = 'admin_dashboard.php?export_pdf=1&report_type=users';
        }
        
        function exportTripReport() {
            window.location.href = 'admin_dashboard.php?export_pdf=1&report_type=trips';
        }
        
        function exportLocationReport() {
            window.location.href = 'admin_dashboard.php?export_pdf=1&report_type=locations';
        }
        
        function exportCSV() {
            alert('CSV export would be implemented here. This would generate a CSV file with all system data.');
        }
        
        // Edit User Function - FIXED
        async function editUser(userId) {
            try {
                const response = await fetch(`admin_dashboard.php?ajax=get_data&type=user&id=${userId}`);
                const user = await response.json();
                
                if (!user || user.error) {
                    alert('Error loading user data. Please try again.');
                    return;
                }
                
                const formHtml = `
                    <input type="hidden" name="user_id" value="${user.id}">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" value="${user.username}" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="${user.email}" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">New Password (leave blank to keep current)</label>
                            <input type="password" class="form-control" name="password" placeholder="Enter new password">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" name="confirm_password" placeholder="Confirm new password">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <select class="form-select" name="role" required>
                                <option value="user" ${user.role === 'user' ? 'selected' : ''}>User</option>
                                <option value="admin" ${user.role === 'admin' ? 'selected' : ''}>Admin</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="active" ${user.status === 'active' ? 'selected' : ''}>Active</option>
                                <option value="inactive" ${user.status === 'inactive' ? 'selected' : ''}>Inactive</option>
                            </select>
                        </div>
                    </div>
                `;
                
                document.getElementById('editUserForm').innerHTML = formHtml;
                new bootstrap.Modal(document.getElementById('editUserModal')).show();
            } catch (error) {
                console.error('Error fetching user data:', error);
                alert('Error loading user data. Please try again.');
            }
        }
        
        // Edit Location Function - FIXED
        async function editLocation(locationId) {
            try {
                const response = await fetch(`admin_dashboard.php?ajax=get_data&type=location&id=${locationId}`);
                const location = await response.json();
                
                if (!location || location.error) {
                    alert('Error loading location data. Please try again.');
                    return;
                }
                
                const formHtml = `
                    <input type="hidden" name="location_id" value="${location.id}">
                    <input type="hidden" name="current_image" value="${location.image_url || ''}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" value="${location.title.replace(/"/g, '&quot;')}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category" required>
                                <option value="attraction" ${location.category === 'attraction' ? 'selected' : ''}>Attraction</option>
                                <option value="restaurant" ${location.category === 'restaurant' ? 'selected' : ''}>Restaurant</option>
                                <option value="hotel" ${location.category === 'hotel' ? 'selected' : ''}>Hotel</option>
                                <option value="landmark" ${location.category === 'landmark' ? 'selected' : ''}>Landmark</option>
                                <option value="nature" ${location.category === 'nature' ? 'selected' : ''}>Nature</option>
                                <option value="shopping" ${location.category === 'shopping' ? 'selected' : ''}>Shopping</option>
                                <option value="beach" ${location.category === 'beach' ? 'selected' : ''}>Beach</option>
                                <option value="mountain" ${location.category === 'mountain' ? 'selected' : ''}>Mountain</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" value="${location.city.replace(/"/g, '&quot;')}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <input type="text" class="form-control" name="country" value="${location.country.replace(/"/g, '&quot;')}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Short Description</label>
                            <input type="text" class="form-control" name="short_description" value="${location.short_description.replace(/"/g, '&quot;')}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" required>${location.description}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Latitude</label>
                            <input type="number" step="any" class="form-control" name="latitude" value="${location.latitude || ''}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Longitude</label>
                            <input type="number" step="any" class="form-control" name="longitude" value="${location.longitude || ''}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price Range</label>
                            <select class="form-select" name="price_range" required>
                                <option value="PKR" ${location.price_range === 'PKR' ? 'selected' : ''}>Budget (PKR)</option>
                                <option value="PKR" ${location.price_range === 'PKR' ? 'selected' : ''}>Moderate (PKR)</option>
                                <option value="PKR" ${location.price_range === 'PKR' ? 'selected' : ''}>Expensive (PKR)</option>
                                <option value="PKR" ${location.price_range === 'PKR' ? 'selected' : ''}>Luxury (PKR)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="published" ${location.status === 'published' ? 'selected' : ''}>Published</option>
                                <option value="draft" ${location.status === 'draft' ? 'selected' : ''}>Draft</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Current Image</label>
                            ${location.image_url ? `<img src="${location.image_url}" alt="${location.title.replace(/"/g, '&quot;')}" class="img-fluid mb-2" style="max-height: 200px;"><br>` : ''}
                            <label class="form-label">Update Image</label>
                            <input type="file" class="form-control" name="location_image" accept="image/*">
                            <small class="text-white">Leave empty to keep current image</small>
                        </div>
                    </div>
                `;
                
                document.getElementById('editLocationForm').innerHTML = formHtml;
                new bootstrap.Modal(document.getElementById('editLocationModal')).show();
            } catch (error) {
                console.error('Error fetching location data:', error);
                alert('Error loading location data. Please try again.');
            }
        }
        
        // Edit Employee Function - FIXED
        async function editEmployee(employeeId) {
            try {
                const response = await fetch(`admin_dashboard.php?ajax=get_data&type=employee&id=${employeeId}`);
                const employee = await response.json();
                
                if (!employee || employee.error) {
                    alert('Error loading employee data. Please try again.');
                    return;
                }
                
                const formHtml = `
                    <input type="hidden" name="employee_id" value="${employee.id}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name" value="${employee.first_name.replace(/"/g, '&quot;')}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name" value="${employee.last_name.replace(/"/g, '&quot;')}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="${employee.email}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="phone" value="${employee.phone || ''}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Position</label>
                            <select class="form-select" name="position" required>
                                <option value="manager" ${employee.position === 'manager' ? 'selected' : ''}>Manager</option>
                                <option value="developer" ${employee.position === 'developer' ? 'selected' : ''}>Developer</option>
                                <option value="designer" ${employee.position === 'designer' ? 'selected' : ''}>Designer</option>
                                <option value="sales" ${employee.position === 'sales' ? 'selected' : ''}>Sales Executive</option>
                                <option value="support" ${employee.position === 'support' ? 'selected' : ''}>Support Staff</option>
                                <option value="admin" ${employee.position === 'admin' ? 'selected' : ''}>Administrator</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Department</label>
                            <select class="form-select" name="department" required>
                                <option value="technology" ${employee.department === 'technology' ? 'selected' : ''}>Technology</option>
                                <option value="sales" ${employee.department === 'sales' ? 'selected' : ''}>Sales</option>
                                <option value="marketing" ${employee.department === 'marketing' ? 'selected' : ''}>Marketing</option>
                                <option value="operations" ${employee.department === 'operations' ? 'selected' : ''}>Operations</option>
                                <option value="support" ${employee.department === 'support' ? 'selected' : ''}>Customer Support</option>
                                <option value="hr" ${employee.department === 'hr' ? 'selected' : ''}>Human Resources</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Salary ($)</label>
                            <input type="number" step="0.01" class="form-control" name="salary" value="${employee.salary}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hire Date</label>
                            <input type="date" class="form-control" name="hire_date" value="${employee.hire_date}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="active" ${employee.status === 'active' ? 'selected' : ''}>Active</option>
                                <option value="inactive" ${employee.status === 'inactive' ? 'selected' : ''}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2">${employee.address || ''}</textarea>
                        </div>
                    </div>
                `;
                
                document.getElementById('editEmployeeForm').innerHTML = formHtml;
                new bootstrap.Modal(document.getElementById('editEmployeeModal')).show();
            } catch (error) {
                console.error('Error fetching employee data:', error);
                alert('Error loading employee data. Please try again.');
            }
        }
        
        // Edit Trip Function - FIXED
        async function editTrip(tripId) {
            try {
                const response = await fetch(`admin_dashboard.php?ajax=get_data&type=trip&id=${tripId}`);
                const trip = await response.json();
                
                if (!trip || trip.error) {
                    alert('Error loading trip data. Please try again.');
                    return;
                }
                
                const formHtml = `
                    <input type="hidden" name="trip_id" value="${trip.id}">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" value="${trip.title.replace(/"/g, '&quot;')}" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" required>${trip.description}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" value="${trip.city.replace(/"/g, '&quot;')}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <input type="text" class="form-control" name="country" value="${trip.country.replace(/"/g, '&quot;')}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Start Date</label>
                            <input type="date" class="form-control" name="start_date" value="${trip.start_date}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control" name="end_date" value="${trip.end_date}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="active" ${trip.status === 'active' ? 'selected' : ''}>Active</option>
                                <option value="completed" ${trip.status === 'completed' ? 'selected' : ''}>Completed</option>
                                <option value="cancelled" ${trip.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                            </select>
                        </div>
                    </div>
                `;
                
                document.getElementById('editTripForm').innerHTML = formHtml;
                new bootstrap.Modal(document.getElementById('editTripModal')).show();
            } catch (error) {
                console.error('Error fetching trip data:', error);
                alert('Error loading trip data. Please try again.');
            }
        }
        
        // Smooth scrolling for sidebar navigation
        document.querySelectorAll('.sidebar-menu a').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Custom report form submission
        document.getElementById('customReportForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const params = new URLSearchParams();
            for (let [key, value] of formData) {
                if (value) params.append(key, value);
            }
            if (params.get('format') === 'pdf') {
                window.location.href = 'admin_dashboard.php?export_pdf=1&' + params.toString();
            } else {
                alert('CSV export would be generated here. In a real implementation, this would trigger a CSV download.');
            }
        });
    </script>
</body>
</html>