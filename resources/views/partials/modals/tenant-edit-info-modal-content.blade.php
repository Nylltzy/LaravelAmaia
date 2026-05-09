      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editInfoLabel">Edit Tenant Information</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editTenantForm" method="POST" action="{{ $tenantFormAction ?? route('api.tenants.store') }}">
            @csrf
            @isset($applicationType)
              <input type="hidden" name="type" value="{{ $applicationType }}">
            @endisset
            <div class="edit-page" data-page="1">
              <div class="mb-3">
                <h5 class="text-center mb-4 fw-bold">RESIDENT'S INFORMATION SHEET</h5>
                <div id="teLeaseAssignmentFields">
                  <div class="mb-3">
                    <label for="teTower" class="form-label fw-bold">Tower or Phase:</label>
                    <select id="teTower" name="tower" class="form-select">
                      <option value="">-- Select Tower --</option>
                      <option value="Tower 1">Tower 1</option>
                      <option value="Tower 2">Tower 2</option>
                    </select>
                    <div class="invalid-feedback">This field is required.</div>
                  </div>
                  <div class="mb-3">
                    <label for="teUnit" class="form-label fw-bold">Unit No. or Block No.:</label>
                    <div class="position-relative">
                      <input type="text" id="teUnit" placeholder="Unit No." name="unit" class="form-control" autocomplete="off">
                      <div id="tenantUnitSuggestionsMenu" class="list-group position-absolute top-100 start-0 end-0 mt-1 shadow-sm d-none" style="max-height: 220px; overflow-y: auto; z-index: 1080;"></div>
                      <div class="invalid-feedback">This field is required.</div>
                    </div>
                  </div>
                  <div class="mb-3">
                    <label for="teOwnerName" class="form-label fw-bold">Owner of Unit:</label>
                    <input type="text" id="teOwnerName" class="form-control" value="No owner assigned to this unit." readonly>
                  </div>
                  <div class="mb-3">
                    <label for="teParking" class="form-label fw-bold">Parking or Lot No.:</label>
                    <input type="text" id="teParking" placeholder="Parking" name="parking" class="form-control">
                  </div>
                </div>
                <div class="mb-3">
                  <div class="form-label fw-bold mb-2">Lease Type:</div>
                  <div class="d-flex flex-wrap gap-3">
                    <div class="form-check">
                      <input type="checkbox" id="teLeaseTypeShort" class="form-check-input">
                      <label for="teLeaseTypeShort" class="form-check-label">Short Term Lease</label>
                    </div>
                    <div class="form-check">
                      <input type="checkbox" id="teLeaseTypeLong" class="form-check-input" checked>
                      <label for="teLeaseTypeLong" class="form-check-label">Long Term Lease</label>
                    </div>
                  </div>
                  <input type="hidden" id="teLeaseType" name="leaseType" value="Long Term">
                </div>

                <div class="mb-3">
                  <h6>Resident's Name</h6>
                  <div class="mb-3">
                    <label for="teTitle" class="form-label fw-bold">Title:</label>
                    <input type="text" id="teTitle" name="title" class="form-control">
                  </div>
                  <div class="mb-3">
                    <label for="teLast" class="form-label fw-bold">Last Name:</label>
                    <input type="text" id="teLast" name="last" class="form-control">
                  </div>
                  <div class="mb-3">
                    <label for="teFirst" class="form-label fw-bold">First Name:</label>
                    <input type="text" id="teFirst" name="first" class="form-control">
                  </div>
                  <div class="mb-3">
                    <label for="teMiddle" class="form-label fw-bold">Middle Name:</label>
                    <input type="text" id="teMiddle" name="middle" class="form-control">
                  </div>
                  <div class="mb-3">
                    <label for="teGender" class="form-label fw-bold">Gender:</label>
                    <select id="teGender" name="gender" class="form-select">
                      <option value="">-- Select Gender --</option>
                      <option value="Male">Male</option>
                      <option value="Female">Female</option>
                      <option value="Other">Other</option>
                    </select>
                  </div>
                </div>
              </div>

              <div id="teLongTermLeaseFields">
                <div id="teContractDatesRow" class="row g-3">
                  <div class="col-12 col-md-6">
                    <label for="teContractStart" class="form-label fw-bold">Contract Started:</label>
                    <input type="date" id="teContractStart" name="contractStart" class="form-control">
                  </div>
                  <div class="col-12 col-md-6">
                    <label for="teContractEnd" class="form-label fw-bold">Contract Ends:</label>
                    <input type="date" id="teContractEnd" name="contractEnd" class="form-control">
                  </div>
                </div>
                <div id="teHistoricalDocsPanel" class="border rounded p-3 mt-3 d-none">
                  <div class="alert alert-warning mb-3">
                    <div class="mb-1">This contract end date is before today, so this occupant is treated as historical. Upload documents for the historical record below.</div>
                  </div>
                  <div class="mb-3">
                    <label for="teHistoricalDocsFiles" class="form-label">Documents</label>
                    <input type="file" id="teHistoricalDocsFiles" class="form-control" multiple />
                    <div class="form-text">Upload PDF or image files for historical documents.</div>
                  </div>
                  <div id="teHistoricalDocsError" class="mb-2"></div>
                  <button type="button" class="btn btn-success btn-sm" id="teHistoricalDocsUploadBtn">Upload Historical Documents</button>
                </div>
              </div>

              <div id="teLongTermPage1Fields">
                <hr/><h6>Resident's Data</h6>
                <div class="mb-3">
                  <label for="teBirth" class="form-label fw-bold">Birthdate (mm/dd/yyyy):</label>
                  <input id="teBirth" type="date" name="birth" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="teCivil" class="form-label fw-bold">Civil Status:</label>
                  <select id="teCivil" name="civil" class="form-select">
                      <option value="">-- Select Civil Status --</option>
                      <option value="Single">Single</option>
                      <option value="Married">Married</option>
                      <option value="Widowed">Widowed</option>
                      <option value="Separated">Separated</option>
                      <option value="Divorced">Divorced</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label for="teNationality" class="form-label fw-bold">Nationality:</label>
                  <input type="text" id="teNationality" name="nationality" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="teACR" class="form-label fw-bold">ACR No. (for foreigners):</label>
                  <input type="text" id="teACR" name="acr" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="teCompany" class="form-label fw-bold">Company Name:</label>
                  <input type="text" id="teCompany" name="company" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="teProfession" class="form-label fw-bold">Profession:</label>
                  <input type="text" id="teProfession" name="profession" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="teTIN" class="form-label fw-bold">Tax Identification No.:</label>
                  <input type="text" id="teTIN" name="tin" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="tePermanent" class="form-label fw-bold">Permanent Address:</label>
                  <input type="text" id="tePermanent" name="permanent" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="teMailing" class="form-label fw-bold">Preferred Mailing Address:</label>
                  <input type="text" id="teMailing" name="mailing" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="teMobile" class="form-label fw-bold">Mobile Phone No.:</label>
                  <input type="tel" id="teMobile" name="mobile" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="teHome" class="form-label fw-bold">Home Phone No.:</label>
                  <input type="tel" id="teHome" name="home" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="teWork" class="form-label fw-bold">Work Phone No.:</label>
                  <input type="tel" id="teWork" name="work" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="teEmailPersonal" class="form-label fw-bold">Personal E-mail Address:</label>
                  <input type="email" id="teEmailPersonal" name="emailPersonal" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="teEmailWork" class="form-label fw-bold">Work E-mail Address:</label>
                  <input type="email" id="teEmailWork" name="emailWork" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="teHobbies" class="form-label fw-bold">Hobbies / Interests:</label>
                  <input type="text" id="teHobbies" name="hobbies" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="teSports" class="form-label fw-bold">Sports:</label>
                  <input type="text" id="teSports" name="sports" class="form-control">
                </div>
              </div>
            </div>
            <div class="edit-page d-none" data-page="2">
              <h6>Spouse's Data</h6>
              <div class="mb-3">
                <label for="teSpouseTitle" class="form-label fw-bold">Title:</label>
                <input type="text" id="teSpouseTitle" name="spouseTitle" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseLast" class="form-label fw-bold">Last Name:</label>
                <input type="text" id="teSpouseLast" name="spouseLast" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseFirst" class="form-label fw-bold">First Name:</label>
                <input type="text" id="teSpouseFirst" name="spouseFirst" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseMiddle" class="form-label fw-bold">Middle Name:</label>
                <input type="text" id="teSpouseMiddle" name="spouseMiddle" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseBirth" class="form-label fw-bold">Birthdate:</label>
                <input id="teSpouseBirth" type="date" name="spouseBirth" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseGender" class="form-label fw-bold">Gender:</label>
                <select id="teSpouseGender" name="spouseGender" class="form-select">
                    <option value="">-- Select Gender --</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="teSpouseCivil" class="form-label fw-bold">Civil Status:</label>
                <select id="teSpouseCivil" name="spouseCivil" class="form-select">
                    <option value="">-- Select Civil Status --</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Widowed">Widowed</option>
                    <option value="Separated">Separated</option>
                    <option value="Divorced">Divorced</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="teSpouseNationality" class="form-label fw-bold">Nationality:</label>
                <input type="text" id="teSpouseNationality" name="spouseNationality" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseCompany" class="form-label fw-bold">Company Name:</label>
                <input type="text" id="teSpouseCompany" name="spouseCompany" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseProfession" class="form-label fw-bold">Profession:</label>
                <input type="text" id="teSpouseProfession" name="spouseProfession" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseTIN" class="form-label fw-bold">Tax Identification No.:</label>
                <input type="text" id="teSpouseTIN" name="spouseTIN" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseMobile" class="form-label fw-bold">Mobile Phone No.:</label>
                <input type="tel" id="teSpouseMobile" name="spouseMobile" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseHome" class="form-label fw-bold">Home Phone No.:</label>
                <input type="tel" id="teSpouseHome" name="spouseHome" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseWork" class="form-label fw-bold">Work Phone No.:</label>
                <input type="tel" id="teSpouseWork" name="spouseWork" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseEmailPersonal" class="form-label fw-bold">Personal E-mail Address:</label>
                <input type="email" id="teSpouseEmailPersonal" name="spouseEmailPersonal" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseEmailWork" class="form-label fw-bold">Work E-mail Address:</label>
                <input type="email" id="teSpouseEmailWork" name="spouseEmailWork" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseHobbies" class="form-label fw-bold">Hobbies / Interests:</label>
                <input type="text" id="teSpouseHobbies" name="spouseHobbies" class="form-control">
              </div>
              <div class="mb-3">
                <label for="teSpouseSports" class="form-label fw-bold">Sports:</label>
                <input type="text" id="teSpouseSports" name="spouseSports" class="form-control">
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
                <textarea id="teKids" name="kids" class="form-control d-none" rows="3"></textarea>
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
                <textarea id="teRelatives" name="relatives" class="form-control d-none" rows="2"></textarea>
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
                <textarea id="teHelpers" name="helpers" class="form-control d-none" rows="2"></textarea>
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
                <textarea id="teNeeds" name="needs" class="form-control d-none" rows="2"></textarea>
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
                <textarea id="teVehicles" name="vehicles" class="form-control d-none" rows="2"></textarea>
              </div>
              <div class="mb-3">
                <h6>Contact Person In Case Of Emergency (should not be living in the unit):</h6>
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
                        <td><input type="text" class="form-control form-control-sm teEmergencyName" name="teEmergencyName" placeholder="Full name"></td>
                        <td><input type="text" class="form-control form-control-sm teEmergencyRelation" name="teEmergencyRelation" placeholder="Relation"></td>
                        <td><input type="text" class="form-control form-control-sm teEmergencyContact" name="teEmergencyContact" placeholder="Contact numbers"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addEmergencyRowBtn">Add</button>
                <textarea id="teEmergencyList" name="emergencyList" class="form-control d-none" rows="2"></textarea>
                <input type="text" id="teEmergencyName" name="emergencyName" class="form-control d-none">
                <input type="text" id="teEmergencyRelation" name="emergencyRelation" class="form-control d-none">
                <input type="text" id="teEmergencyContact" name="emergencyContact" class="form-control d-none">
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
