<?php
include 'header.inc';
?>

<main>

    <h2>Apply for a Position</h2>
    <p>Please complete the form below. All fields except “Other skills” are required.</p>

    <form action="https://mercury.swin.edu.au/it000000/formtest.php" method="post" class="form-layout">

     
        <fieldset>
            <legend>Job Details</legend>
            <div class="form-row">
                <label for="jobRef">Job reference number:</label>
                <select id="jobRef" name="jobRef" required>
                    <option value="FE102">FE102 – Front-End Developer</option>
                    <option value="CE204">CE204 – Cloud Engineer</option>
                </select>
            </div>
        </fieldset>

       
        <fieldset>
            <legend>Personal Information</legend>
            <div class="form-row">
                <label for="firstName">First name:</label>
                <input type="text" id="firstName" name="firstName" pattern="[A-Za-z]{1,20}" required>
            </div>

            <div class="form-row">
                <label for="lastName">Last name:</label>
                <input type="text" id="lastName" name="lastName" pattern="[A-Za-z]{1,20}" required>
            </div>

            <div class="form-row">
                <label for="dob">Date of birth:</label>
                <input type="date" id="dob" name="dob" required>
            </div>

            <div class="form-row">
                <label>Gender:</label>
                <div class="radio-group">
                    <label><input type="radio" name="gender" value="Female" required> Female</label>
                    <label><input type="radio" name="gender" value="Male"> Male</label>
    
                </div>
            </div>
        </fieldset>

       
        <fieldset>
            <legend>Address</legend>
            <div class="form-row">
                <label for="unitNumber">Unit number:</label>
                <input type="text" id="unitNumber" name="unitNumber" pattern="\d{1,5}" required>
            </div>

            <div class="form-row">
                <label for="buildingNumber">Building number:</label>
                <input type="text" id="buildingNumber" name="buildingNumber" pattern="\d{1,5}" required>
            </div>

            <div class="form-row">
                <label for="streetNumber">Street number:</label>
                <input type="text" id="streetNumber" name="streetNumber" pattern="\d{1,5}" required>
            </div>

            <div class="form-row">
                <label for="streetName">Street name:</label>
                <input type="text" id="streetName" name="streetName" maxlength="40" required>
            </div>

            <div class="form-row">
                <label for="zone">Zone:</label>
                <input type="text" id="zone" name="zone" pattern="\d{1,2}" required>
            </div>

            <div class="form-row">
                <label for="city">City:</label>
                <input type="text" id="city" name="city" maxlength="40" required>
            </div>
        </fieldset>

        
        <fieldset>
            <legend>Contact Details</legend>
            <div class="form-row">
                <label for="email">Email address:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-row">
                <label for="phone">Phone number:</label>
                <input type="tel" id="phone" name="phone" pattern="\d{8,12}" placeholder="e.g. 12345678" required>
            </div>
        </fieldset>

   
        <fieldset>
            <legend>Technical Skills</legend>
            <div class="checkbox-group">
                <label><input type="checkbox" name="skills[]" value="HTML & CSS" checked> HTML & CSS</label>
                <label><input type="checkbox" name="skills[]" value="JavaScript"> JavaScript</label>
                <label><input type="checkbox" name="skills[]" value="Basic Web Formatting"> Basic Web Formatting</label>
                <label><input type="checkbox" name="skills[]" value="SQL"> SQL / Databases</label>
            </div>
        </fieldset>

       
        <fieldset>
            <legend>Other Skills (optional)</legend>
            <div class="form-row">
                <textarea id="otherSkills" name="otherSkills" rows="4"></textarea>
            </div>
        </fieldset>

        <div class="form-buttons">
            <button type="submit">Apply</button>
            <button type="reset">Clear</button>
        </div>

    </form>

</main>


</body>
</html>
