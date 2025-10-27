// Reports logic for filtering and displaying transaction history

async function loadReports() {
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;

    try {
        const result = await getOrders(startDate, endDate);
        if (result.success) {
            displayReports(result.orders, result.total);
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    } catch (error) {
        console.error('Error loading reports:', error);
        Swal.fire('Error', 'Failed to load reports', 'error');
    }
}

function displayReports(orders, total) {
    const tableBody = document.getElementById('reportsTableBody');
    const totalElement = document.getElementById('totalAmount');

    if (!tableBody || !totalElement) return;

    tableBody.innerHTML = '';

    if (orders.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="6" class="text-center">No transactions found</td></tr>';
        totalElement.textContent = '₱0.00';
        return;
    }

    orders.forEach(order => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${order.order_number}</td>
            <td>${order.product_name}</td>
            <td>${order.quantity}</td>
            <td>₱${parseFloat(order.total_price).toFixed(2)}</td>
            <td>${order.ordered_by}</td>
            <td>${new Date(order.date_added).toLocaleString()}</td>
        `;
        tableBody.appendChild(row);
    });

    totalElement.textContent = `₱${parseFloat(total).toFixed(2)}`;
}

async function printReport() {
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    const totalAmount = document.getElementById('totalAmount').textContent;

    const result = await Swal.fire({
        title: 'Print Report',
        text: 'This will generate a PDF of the current report. Continue?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, print',
        cancelButtonText: 'Cancel'
    });

    if (result.isConfirmed) {
        // For now, we'll use window.print() as a placeholder
        // In a real implementation, you'd integrate with a PDF library like jsPDF
        window.print();
    }
}

// Load reports on page load
document.addEventListener('DOMContentLoaded', loadReports);
