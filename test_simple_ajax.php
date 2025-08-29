<?php
echo "<h1>Test Simple AJAX Endpoints</h1>";
echo "<p>Testing simplified AJAX calls by data_id</p>";

$test_urls = [
    "UK ID 1: <a href='index.php?page=a1p9sd8e&action=load_uk_data&data_id=1' target='_blank'>index.php?page=a1p9sd8e&action=load_uk_data&data_id=1</a>",
    "UP ID 1: <a href='index.php?page=a1p9sd8e&action=load_up_data&data_id=1' target='_blank'>index.php?page=a1p9sd8e&action=load_up_data&data_id=1</a>",
    "UK ID 2: <a href='index.php?page=a1p9sd8e&action=load_uk_data&data_id=2' target='_blank'>index.php?page=a1p9sd8e&action=load_uk_data&data_id=2</a>",
    "UP ID 2: <a href='index.php?page=a1p9sd8e&action=load_up_data&data_id=2' target='_blank'>index.php?page=a1p9sd8e&action=load_up_data&data_id=2</a>"
];

echo "<h2>Test Links:</h2>";
echo "<ul>";
foreach ($test_urls as $url) {
    echo "<li>$url</li>";
}
echo "</ul>";

echo "<h2>JavaScript AJAX Test:</h2>";
echo "<button onclick='testAjaxUK(1)'>Test UK ID 1</button> ";
echo "<button onclick='testAjaxUP(1)'>Test UP ID 1</button> ";
echo "<button onclick='testAjaxUK(2)'>Test UK ID 2</button> ";
echo "<button onclick='testAjaxUP(2)'>Test UP ID 2</button>";

echo "<div id='result' style='margin-top: 20px; padding: 10px; border: 1px solid #ccc; min-height: 100px;'>";
echo "<strong>Test Results:</strong><br>";
echo "</div>";
?>

<script>
function testAjaxUK(dataId) {
    const url = `index.php?page=a1p9sd8e&action=load_uk_data&data_id=${dataId}`;
    document.getElementById('result').innerHTML += `<br>🔄 Testing UK ID ${dataId}...<br>`;
    
    fetch(url)
    .then(response => response.json())
    .then(result => {
        document.getElementById('result').innerHTML += `✅ UK ID ${dataId}: ${result.success ? 'SUCCESS' : 'FAILED'} - ${result.message || 'OK'}<br>`;
        if (result.data) {
            document.getElementById('result').innerHTML += `   Data: ${result.data.nama_unit || 'N/A'}<br>`;
        }
    })
    .catch(error => {
        document.getElementById('result').innerHTML += `❌ UK ID ${dataId}: ERROR - ${error.message}<br>`;
    });
}

function testAjaxUP(dataId) {
    const url = `index.php?page=a1p9sd8e&action=load_up_data&data_id=${dataId}`;
    document.getElementById('result').innerHTML += `<br>🔄 Testing UP ID ${dataId}...<br>`;
    
    fetch(url)
    .then(response => response.json())
    .then(result => {
        document.getElementById('result').innerHTML += `✅ UP ID ${dataId}: ${result.success ? 'SUCCESS' : 'FAILED'} - ${result.message || 'OK'}<br>`;
        if (result.data) {
            document.getElementById('result').innerHTML += `   Data: ${result.data.nama_unit || 'N/A'}<br>`;
        }
    })
    .catch(error => {
        document.getElementById('result').innerHTML += `❌ UP ID ${dataId}: ERROR - ${error.message}<br>`;
    });
}
</script>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
button { margin: 5px; padding: 10px; }
</style>
