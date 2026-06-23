<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

$body_class = 'page-sell';
$page_title = 'Sell on DHX — Create a New Listing';

include 'includes/header.php';
?>

<main class="sell-page-wrapper">
    <div class="sell-container">
        
        <h1 class="sell-main-title">Sell on DHX</h1>

        <form action="process_listing.php" method="POST" enctype="multipart/form-data">
            
            <!-- 📸 PHOTOS UPLOAD SECTION (Strict 4x2 Layout Grid Framework) -->
            <div class="sell-form-group">
                <h2>Photos</h2>
                <p class="sub-label">List up to at least 8 photos in PNG or JPG format.</p>
                
                <div class="photo-upload-grid">
                    <!-- Slot 1: Cover -->
                    <div class="photo-slot" onclick="document.getElementById('file-cover').click();">
                        <svg class="upload-icon-svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                        <span class="slot-caption-text">Add a photo</span>
                        <input type="file" id="file-cover" name="photo_cover" accept="image/*" style="display:none;">
                    </div>

                    <!-- Slot 2: Thumbnail -->
                    <div class="photo-slot" onclick="document.getElementById('file-thumb').click();">
                        <span class="slot-caption-text">Cover photo / thumbnail</span>
                        <input type="file" id="file-thumb" name="photo_thumb" accept="image/*" style="display:none;">
                    </div>

                    <!-- Slot 3: Front -->
                    <div class="photo-slot" onclick="document.getElementById('file-front').click();">
                        <span class="slot-caption-text">Front of jersey</span>
                        <input type="file" id="file-front" name="photo_front" accept="image/*" style="display:none;">
                    </div>

                    <!-- Slot 4: Back -->
                    <div class="photo-slot" onclick="document.getElementById('file-back').click();">
                        <span class="slot-caption-text">Back of jersey</span>
                        <input type="file" id="file-back" name="photo_back" accept="image/*" style="display:none;">
                    </div>

                    <!-- Slot 5: Detail Close up -->
                    <div class="photo-slot" onclick="document.getElementById('file-close').click();">
                        <span class="slot-caption-text">Side / close up</span>
                        <input type="file" id="file-close" name="photo_close" accept="image/*" style="display:none;">
                    </div>

                    <!-- Slot 6: Label -->
                    <div class="photo-slot" onclick="document.getElementById('file-label').click();">
                        <span class="slot-caption-text">Label</span>
                        <input type="file" id="file-label" name="photo_label" accept="image/*" style="display:none;">
                    </div>

                    <!-- Slot 7: Generic Detail -->
                    <div class="photo-slot" onclick="document.getElementById('file-detail').click();">
                        <span class="slot-caption-text">Detail</span>
                        <input type="file" id="file-detail" name="photo_detail" accept="image/*" style="display:none;">
                    </div>

                    <!-- Slot 8: Flaws -->
                    <div class="photo-slot" onclick="document.getElementById('file-flaws').click();">
                        <span class="slot-caption-text">Detail / any flaws on jersey</span>
                        <input type="file" id="file-flaws" name="photo_flaws" accept="image/*" style="display:none;">
                    </div>
                </div>
            </div>

            <!-- 🏷️ PRODUCT NAME SECTION -->
            <div class="sell-form-group">
                <h2>Product Name</h2>
                <label for="info-title">Product Name</label>
                <input type="text" id="info-title" name="title" class="sell-input-field" placeholder="e.g. 2010 Bafana Bafana Home Jersey" required>
            </div>

            <!-- 📝 DESCRIPTION BOX SECTION -->
            <div class="sell-form-group">
                <h2>Description</h2>
                <label for="jersey-description">Description</label>
                <textarea id="jersey-description" name="description" class="sell-textarea-field" placeholder="eg. 2019 Springboks Jersey, Canterbury brand, worn at the 2019 world cup" required></textarea>
            </div>

            <!-- 🗂️ INFO VARIATION SPECIFICS DROPDOWN GROUPS -->
            <div class="sell-form-group">
                <h2>Info</h2>
                
                <div style="display: flex; flex-direction: column; gap: 20px; margin-top: 10px;">
                    <div>
                        <label for="info-sport">Sport</label>
                        <div class="sell-select-wrapper">
                            <select id="info-sport" name="sport" class="sell-select-field" required>
                                <option value="" disabled selected hidden>eg. Rugby / Diski / Cricket</option>
                                <option value="diski">Diski</option>
                                <option value="rugby">Rugby</option>
                                <option value="cricket">Cricket</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="info-league">League / Association</label>
                        <div class="sell-select-wrapper">
                            <select id="info-league" name="league" class="sell-select-field" required disabled>
                                <option value="" disabled selected hidden>Please select a sport first...</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="info-team">Team</label>
                        <input type="text" id="info-team" name="team" class="sell-input-field" placeholder="eg. Blue Bulls, Mamelodi Sundowns, Ajax Cape Town" required>
                    </div>

                    <div>
                        <label for="info-condition">Condition</label>
                        <div class="sell-select-wrapper">
                            <select id="info-condition" name="condition" class="sell-select-field" required>
                                <option value="" disabled selected hidden>eg. Mint / Like New / Worn / Fair</option>
                                <option value="mint">Mint</option>
                                <option value="like-new">Like New</option>
                                <option value="worn">Worn</option>
                                <option value="fair">Fair</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="info-size">Size</label>
                        <div class="sell-select-wrapper">
                            <select id="info-size" name="size" class="sell-select-field" required>
                                <option value="" disabled selected hidden>eg. Kids M / Adult S / Adult M / Unisex</option>
                                <option value="Kids XS">Kids XS</option>
                                <option value="Kids S">Kids S</option>
                                <option value="Kids M">Kids M</option>
                                <option value="Kids L">Kids L</option>
                                <option value="Adult XS">Adult XS</option>
                                <option value="Adult S">Adult S</option>
                                <option value="Adult M">Adult M</option>
                                <option value="Adult L">Adult L</option>
                                <option value="Unisex">Unisex</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="info-tags">Tags (optional)</label>
                        <input type="text" id="info-tags" name="tags" class="sell-input-field" placeholder="eg. retro, Bafana, size M — separate with commas">
                    </div>
                </div>
            </div>

            <!-- 💰 PRICE SPECIFICATION ENTRY -->
            <div class="sell-form-group">
                <h2>Product price</h2>
                <label for="info-price">Item price R</label>
                <input type="text" id="info-price" name="price" class="sell-input-field" placeholder="R 0" required>
            </div>

            <!-- 📍 LOCATION REGIONAL SELECTION -->
            <div class="sell-form-group">
                <h2>Location</h2>
                <label for="info-location">Suburb and city</label>
                <input type="text" id="info-location" name="location" class="sell-input-field" placeholder="eg. Benoni, Johannesburg" required>
            </div>

            <!-- 🚀 ACTION TRIGGER CONTROLS -->
            <div class="sell-action-row">
                <button type="submit" class="sell-submit-btn">List item</button>
            </div>

        </form>

    </div>
</main>

<!-- 🟩 JAVASCRIPT CONNECTIVITY CONTROLLER -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const sportSelect = document.getElementById("info-sport");
    const leagueSelect = document.getElementById("info-league");

    // Define the specific sub-category items for each sport view
    const subCategories = {
        diski: [
            { value: "psl", text: "Premier Soccer League" },
            { value: "bafana", text: "Bafana Bafana" },
            { value: "soweto-giants", text: "Soweto Giants" } // 🟩 Added successfully!
        ],
        rugby: [
            { value: "springboks", text: "Springboks" },
            { value: "provincial-unions", text: "Provincial Unions" }
        ],
        cricket: [
            { value: "proteas-men", text: "Proteas Men" },
            { value: "proteas-women", text: "Proteas Women" }
        ]
    };

    sportSelect.addEventListener("change", () => {
        const selectedSport = sportSelect.value;
        
        // Clear previous options
        leagueSelect.innerHTML = '<option value="" disabled selected hidden>eg. Select League / Association</option>';
        leagueSelect.disabled = false;

        // Populate options based on the selected sport context
        if (subCategories[selectedSport]) {
            subCategories[selectedSport].forEach(league => {
                const option = document.createElement("option");
                option.value = league.value;
                option.text = league.text;
                leagueSelect.appendChild(option);
            });
        }
    });

// 🟩 NEW: Visual feedback for photo slots
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            if (this.files.length > 0) {
                // Change the visual style of the slot to indicate it's 'filled'
                this.parentElement.style.backgroundColor = '#d4edda';
                this.parentElement.style.borderColor = '#28a745';
                // Show file name
                this.parentElement.querySelector('span').textContent = 'Selected';
            }
        });
    });

});
</script>

<?php include 'includes/footer.php'; ?>