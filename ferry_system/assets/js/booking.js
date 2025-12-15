// Booking page functionality
document.addEventListener('DOMContentLoaded', function() {
    const routeRadios = document.querySelectorAll('input[name="route_id"]');
    const numPassengersInput = document.querySelector('input[name="num_passengers"]');
    const travelDateInput = document.querySelector('input[name="travel_date"]');
    
    // Update schedule options when route is selected
    routeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                updateSchedules(this.value);
                updateSummary();
            }
        });
    });
    
    // Update summary when passengers change
    if (numPassengersInput) {
        numPassengersInput.addEventListener('change', updateSummary);
    }
    
    // Update summary when date changes
    if (travelDateInput) {
        travelDateInput.addEventListener('change', updateSummary);
    }
});

function updateSchedules(routeId) {
    const scheduleContainer = document.getElementById('scheduleContainer');
    scheduleContainer.innerHTML = '<p class="text-gray-600">Loading schedules...</p>';
    
    // In a real application, this would fetch schedules via AJAX
    // For now, we'll show a placeholder
    setTimeout(() => {
        scheduleContainer.innerHTML = `
            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-600 transition duration-300">
                <input type="radio" name="schedule_id" value="1" class="w-4 h-4 text-blue-600">
                <div class="ml-4 flex-1">
                    <p class="font-bold">Schedule 1</p>
                    <p class="text-gray-600">08:00 - 10:30</p>
                </div>
            </label>
            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-600 transition duration-300">
                <input type="radio" name="schedule_id" value="2" class="w-4 h-4 text-blue-600">
                <div class="ml-4 flex-1">
                    <p class="font-bold">Schedule 2</p>
                    <p class="text-gray-600">14:00 - 16:30</p>
                </div>
            </label>
        `;
    }, 500);
}

function updateSummary() {
    const selectedRoute = document.querySelector('input[name="route_id"]:checked');
    const selectedSchedule = document.querySelector('input[name="schedule_id"]:checked');
    const numPassengers = document.querySelector('input[name="num_passengers"]').value || 0;
    const travelDate = document.querySelector('input[name="travel_date"]').value;
    
    if (selectedRoute) {
        const routeLabel = selectedRoute.parentElement.querySelector('p').innerText;
        document.getElementById('summaryRoute').innerText = routeLabel || 'Not selected';
        
        // Calculate price (placeholder)
        const pricePerPerson = 50; // This should come from the database
        const totalAmount = pricePerPerson * numPassengers;
        
        document.getElementById('summaryPrice').innerText = '$' + pricePerPerson.toFixed(2);
        document.getElementById('summaryTotal').innerText = '$' + totalAmount.toFixed(2);
    }
    
    if (selectedSchedule) {
        document.getElementById('summarySchedule').innerText = selectedSchedule.parentElement.querySelector('p').innerText;
    }
    
    document.getElementById('summaryPassengers').innerText = numPassengers;
    
    if (travelDate) {
        const dateObj = new Date(travelDate);
        document.getElementById('summaryDate').innerText = dateObj.toLocaleDateString('en-US', { 
            weekday: 'short', 
            year: 'numeric', 
            month: 'short', 
            day: 'numeric' 
        });
    }
}
