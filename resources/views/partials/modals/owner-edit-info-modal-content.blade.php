      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editInfoLabel"><i class="bi bi-person-vcard me-2"></i>Edit Owner Information</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editOwnerForm" method="POST" action="{{ $ownerFormAction ?? route('api.owners.store') }}">
            @csrf
            @isset($applicationType)
              <input type="hidden" name="type" value="{{ $applicationType }}">
            @endisset
            <div class="edit-page" data-page="1">
              <div class="mb-3">
                <h5 class="text-center mb-4 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>OWNERS' INFORMATION SHEET</h5>
                <div class="mb-3">
                  <label for="owTower" class="form-label fw-bold">Tower or Phase:</label>
                  <select id="owTower" name="tower" class="form-select">
                    <option value="">-- Select Tower --</option>
                    <option value="Tower 1">Tower 1</option>
                    <option value="Tower 2">Tower 2</option>
                  </select>
                  <div class="invalid-feedback">This field is required.</div>
                </div>
                <div class="mb-3">
                  <label for="owUnit" class="form-label fw-bold">Unit No. or Block No.:</label>
                  <div class="position-relative">
                    <input type="text" id="owUnit" name="unit" placeholder="Unit No." class="form-control" autocomplete="off">
                    <div id="ownerUnitSuggestionsMenu" class="list-group position-absolute top-100 start-0 end-0 mt-1 shadow-sm d-none" style="max-height: 220px; overflow-y: auto; z-index: 1080;"></div>
                    <div class="invalid-feedback">This field is required.</div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="owCurrentOwnerName" class="form-label fw-bold">Current Owner:</label>
                  <input type="text" id="owCurrentOwnerName" class="form-control" value="No owner assigned to this unit." readonly>
                </div>
                <div class="mb-3">
                  <label for="owParking" class="form-label fw-bold">Parking or Lot No.:</label>
                  <input type="text" id="owParking" name="parking" placeholder="Parking" class="form-control">
                  <div class="invalid-feedback">This field is required.</div>
                </div>
                <div class="mb-3 form-check">
                  <input type="checkbox" id="owHistoricalOwner" name="isHistoricalOwner" value="1" class="form-check-input">
                  <label for="owHistoricalOwner" class="form-check-label">Historical Owner</label>
                  <div class="form-text">Check this when the owner record is for a past/historical ownership rather than an active owner.</div>
                </div>
                <div class="mb-3">
                  <label for="owUnitUse" class="form-label fw-bold">Unit Use:</label>
                  <select id="owUnitUse" name="unitUse" class="form-select">
                    <option value="owner_occupied">Owner Occupied</option>
                    <option value="for_rent">For Rent / Vacant</option>
                  </select>
                  <div class="form-text">Use For Rent / Vacant when the owner bought the unit as an investment and is not currently living there.</div>
                </div>
              </div>
              <hr/><h6><i class="bi bi-person-lines-fill me-2 text-primary"></i>Resident's Data</h6>
              <div class="mb-3">
                <label for="owTitle" class="form-label fw-bold">Title:</label>
                <input type="text" id="owTitle" name="title" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owLast" class="form-label fw-bold">Last Name:</label>
                <input type="text" id="owLast" name="last" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owFirst" class="form-label fw-bold">First Name:</label>
                <input type="text" id="owFirst" name="first" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owMiddle" class="form-label fw-bold">Middle Name:</label>
                <input type="text" id="owMiddle" name="middle" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owGender" class="form-label fw-bold">Gender:</label>
                <select id="owGender" name="gender" class="form-select">
                    <option value="">-- Select Gender --</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="owBirth" class="form-label fw-bold">Birthdate (mm/dd/yyyy):</label>
                <input id="owBirth" type="date" name="birth" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owCivil" class="form-label fw-bold">Civil Status:</label>
                <select id="owCivil" name="civil" class="form-select">
                    <option value="">-- Select Civil Status --</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Widowed">Widowed</option>
                    <option value="Separated">Separated</option>
                    <option value="Divorced">Divorced</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="owNationality" class="form-label fw-bold">Nationality:</label>
                <input type="text" id="owNationality" name="nationality" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owACR" class="form-label fw-bold">ACR No. (for foreigners):</label>
                <input type="text" id="owACR" name="acr" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owCompany" class="form-label fw-bold">Company Name:</label>
                <input type="text" id="owCompany" name="company" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owProfession" class="form-label fw-bold">Profession:</label>
                <input type="text" id="owProfession" name="profession" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owTIN" class="form-label fw-bold">Tax Identification No.:</label>
                <input type="text" id="owTIN" name="tin" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owPermanent" class="form-label fw-bold">Permanent Address:</label>
                <input type="text" id="owPermanent" name="permanent" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owMailing" class="form-label fw-bold">Preferred Mailing Address:</label>
                <input type="text" id="owMailing" name="mailing" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owMobile" class="form-label fw-bold">Mobile Phone No.:</label>
                <input type="tel" id="owMobile" name="mobile" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owHome" class="form-label fw-bold">Home Phone No.:</label>
                <input type="tel" id="owHome" name="home" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owWork" class="form-label fw-bold">Work Phone No.:</label>
                <input type="tel" id="owWork" name="work" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owEmailPersonal" class="form-label fw-bold">Personal E-mail Address:</label>
                <input type="email" id="owEmailPersonal" name="emailPersonal" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owEmailWork" class="form-label fw-bold">Work E-mail Address:</label>
                <input type="email" id="owEmailWork" name="emailWork" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owHobbies" class="form-label fw-bold">Hobbies / Interests:</label>
                <input type="text" id="owHobbies" name="hobbies" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSports" class="form-label fw-bold">Sports:</label>
                <input type="text" id="owSports" name="sports" class="form-control">
              </div>
            </div>
            <div class="edit-page d-none" data-page="2">
              <h6><i class="bi bi-people-fill me-2 text-primary"></i>Spouse's Data</h6>
              <div class="mb-3">
                <label for="owSpTitle" class="form-label fw-bold">Title:</label>
                <input type="text" id="owSpTitle" name="spouseTitle" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpLast" class="form-label fw-bold">Last Name:</label>
                <input type="text" id="owSpLast" name="spouseLast" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpFirst" class="form-label fw-bold">First Name:</label>
                <input type="text" id="owSpFirst" name="spouseFirst" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpMiddle" class="form-label fw-bold">Middle Name:</label>
                <input type="text" id="owSpMiddle" name="spouseMiddle" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpBirth" class="form-label fw-bold">Birthdate:</label>
                <input id="owSpBirth" type="date" name="spouseBirth" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpGender" class="form-label fw-bold">Gender:</label>
                <select id="owSpGender" name="spouseGender" class="form-select">
                    <option value="">-- Select Gender --</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="owSpCivil" class="form-label fw-bold">Civil Status:</label>
                <select id="owSpCivil" name="spouseCivil" class="form-select">
                    <option value="">-- Select Civil Status --</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Widowed">Widowed</option>
                    <option value="Separated">Separated</option>
                    <option value="Divorced">Divorced</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="owSpNationality" class="form-label fw-bold">Nationality:</label>
                <input type="text" id="owSpNationality" name="spouseNationality" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpCompany" class="form-label fw-bold">Company Name:</label>
                <input type="text" id="owSpCompany" name="spouseCompany" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpProfession" class="form-label fw-bold">Profession:</label>
                <input type="text" id="owSpProfession" name="spouseProfession" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpTIN" class="form-label fw-bold">Tax Identification No.:</label>
                <input type="text" id="owSpTIN" name="spouseTIN" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpMobile" class="form-label fw-bold">Mobile Phone No.:</label>
                <input type="tel" id="owSpMobile" name="spouseMobile" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpHome" class="form-label fw-bold">Home Phone No.:</label>
                <input type="tel" id="owSpHome" name="spouseHome" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpWork" class="form-label fw-bold">Work Phone No.:</label>
                <input type="tel" id="owSpWork" name="spouseWork" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpEmailPersonal" class="form-label fw-bold">Personal E-mail Address:</label>
                <input type="email" id="owSpEmailPersonal" name="spouseEmailPersonal" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpEmailWork" class="form-label fw-bold">Work E-mail Address:</label>
                <input type="email" id="owSpEmailWork" name="spouseEmailWork" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpHobbies" class="form-label fw-bold">Hobbies / Interests:</label>
                <input type="text" id="owSpHobbies" name="spouseHobbies" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpSports" class="form-label fw-bold">Sports:</label>
                <input type="text" id="owSpSports" name="spouseSports" class="form-control">
              </div>
            </div>
            <div class="edit-page d-none" data-page="3">
              <div class="mb-3">
                <div class="form-label fw-bold">Kids' Information</div>
                <div class="table-responsive border rounded">
                  <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>Birthdate</th>
                        <th>Grade / Year Level</th>
                      </tr>
                    </thead>
                    <tbody id="kidsTableBody">
                      <tr>
                        <td><input type="text" class="form-control form-control-sm kid-name" name="kid_name" placeholder="Full name"></td>
                        <td><input type="text" class="form-control form-control-sm kid-gender" name="kid_gender" placeholder="Gender"></td>
                        <td><input type="number" class="form-control form-control-sm kid-age" name="kid_age" min="0" placeholder="Age"></td>
                        <td><input type="date" class="form-control form-control-sm kid-birthdate" name="kid_birthdate"></td>
                        <td><input type="text" class="form-control form-control-sm kid-grade" name="kid_grade" placeholder="Grade / Year"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addKidRowBtn">Add</button>
                <textarea id="owKids" name="kids" class="form-control d-none" rows="3"></textarea>
              </div>
              <div class="mb-3">
                <div class="form-label fw-bold">Other Relatives Living in the Unit:</div>
                <div class="table-responsive border rounded">
                  <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Relation</th>
                      </tr>
                    </thead>
                    <tbody id="relativesTableBody">
                      <tr>
                        <td><input type="text" class="form-control form-control-sm relative-name" name="relative_name" placeholder="Full name"></td>
                        <td><input type="number" class="form-control form-control-sm relative-age" name="relative_age" min="0" placeholder="Age"></td>
                        <td><input type="text" class="form-control form-control-sm relative-relation" name="relative_relation" placeholder="Relation"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addRelativeRowBtn">Add</button>
                <textarea id="owRelatives" name="relatives" class="form-control d-none" rows="2"></textarea>
              </div>
              <div class="mb-3">
                <div class="form-label fw-bold">Domestic Helpers;</div>
                <div class="table-responsive border rounded">
                  <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Stay-in</th>
                        <th>Stay-out</th>
                        <th>Day Off</th>
                      </tr>
                    </thead>
                    <tbody id="helpersTableBody">
                      <tr>
                        <td><input type="text" class="form-control form-control-sm helper-name" name="helper_name" placeholder="Full name"></td>
                        <td><input type="text" class="form-control form-control-sm helper-position" name="helper_position" placeholder="Position"></td>
                        <td class="text-center"><input type="checkbox" class="form-check-input helper-stayin" name="helper_stayin"></td>
                        <td class="text-center"><input type="checkbox" class="form-check-input helper-stayout" name="helper_stayout"></td>
                        <td><input type="text" class="form-control form-control-sm helper-dayoff" name="helper_dayoff" placeholder="Day off"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addHelperRowBtn">Add</button>
                <textarea id="owHelpers" name="helpers" class="form-control d-none" rows="2"></textarea>
              </div>
              <div class="mb-3">
                <div class="form-label fw-bold">With Special Needs (During Emergencies):</div>
                <div class="table-responsive border rounded">
                  <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Name</th>
                        <th>PWD</th>
                        <th>Others</th>
                        <th>Description / Instruction</th>
                      </tr>
                    </thead>
                    <tbody id="needsTableBody">
                      <tr>
                        <td><input type="text" class="form-control form-control-sm need-name" name="need_name" placeholder="Full name"></td>
                        <td class="text-center"><input type="checkbox" class="form-check-input need-pwd" name="need_pwd"></td>
                        <td class="text-center"><input type="checkbox" class="form-check-input need-others" name="need_others"></td>
                        <td><input type="text" class="form-control form-control-sm need-description" name="need_description" placeholder="Instruction"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addNeedRowBtn">Add</button>
                <textarea id="owNeeds" name="needs" class="form-control d-none" rows="2"></textarea>
              </div>
              <div class="mb-3">
                <div class="form-label fw-bold">Registered Vehicles:</div>
                <div class="table-responsive border rounded">
                  <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Type</th>
                        <th>Brand</th>
                        <th>Model</th>
                        <th>Color</th>
                        <th>Plate No.</th>
                      </tr>
                    </thead>
                    <tbody id="vehiclesTableBody">
                      <tr>
                        <td><input type="text" class="form-control form-control-sm vehicle-type" name="vehicle_type" placeholder="Type"></td>
                        <td><input type="text" class="form-control form-control-sm vehicle-brand" name="vehicle_brand" placeholder="Brand"></td>
                        <td><input type="text" class="form-control form-control-sm vehicle-model" name="vehicle_model" placeholder="Model"></td>
                        <td><input type="text" class="form-control form-control-sm vehicle-color" name="vehicle_color" placeholder="Color"></td>
                        <td><input type="text" class="form-control form-control-sm vehicle-plate" name="vehicle_plate" placeholder="Plate no."></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addVehicleRowBtn">Add</button>
                <textarea id="owVehicles" name="vehicles" class="form-control d-none" rows="2"></textarea>
              </div>
              <div class="mb-3">
                <h6><i class="bi bi-exclamation-triangle me-2 text-danger"></i>Contact Person In Case Of Emergency (should not be living in the unit):</h6>
              </div>
              <div class="mb-3">
                <div class="table-responsive border rounded">
                  <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Name</th>
                        <th>Relation</th>
                        <th>Contact Numbers</th>
                      </tr>
                    </thead>
                    <tbody id="emergencyTableBody">
                      <tr>
                        <td><input type="text" class="form-control form-control-sm owEmergencyName" name="emergency_name" placeholder="Full name"></td>
                        <td><input type="text" class="form-control form-control-sm owEmergencyRelation" name="emergency_relation" placeholder="Relation"></td>
                        <td><input type="text" class="form-control form-control-sm owEmergencyContact" name="emergency_contact" placeholder="Contact numbers"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addEmergencyRowBtn">Add</button>
                <textarea id="owEmergencyList" name="emergencyList" class="form-control d-none" rows="2"></textarea>
                <input type="text" id="owEmergencyName" name="emergencyName" class="form-control d-none">
                <input type="text" id="owEmergencyRelation" name="emergencyRelation" class="form-control d-none">
                <input type="text" id="owEmergencyContact" name="emergencyContact" class="form-control d-none">
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer d-flex align-items-center justify-content-center position-relative">
          <div class="position-absolute start-0 ps-3">
            <button type="button" class="btn btn-outline-secondary d-none" id="backEditBtn">BACK</button>
          </div>
          <div class="page-controls d-flex align-items-center gap-3">
            <div class="pagination-numbers d-flex align-items-center gap-2">
              <span class="page-num active" data-page="1">1</span>
              <span class="page-num" data-page="2">2</span>
              <span class="page-num" data-page="3">3</span>
            </div>
          </div>
          <div class="position-absolute end-0 pe-3">
            <button type="button" class="btn btn-primary me-2" id="submitEditBtn">NEXT</button>
          </div>
        </div>
      </div>
