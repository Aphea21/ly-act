Resubmitted Claims and Viewing Deductible Accumulators in Sirius
DO NOT
Do not assume two claims from the same provider are duplicates. A resubmitted claim may receive a new claim number.
Do not assume a claim was paid just because it was resubmitted. Check the claim status and service lines.
Do not confuse Event Type with claim status.
Do not close ASET just because it encounters an error; it may disconnect your call from Genesis.
Do not confuse medical (M) and prescription (RX) accumulators.
Do not select the wrong plan year, individual/family accumulator, or in-network/out-of-network accumulator.
Do not confuse the accumulator summary with the claims applied to it.
1. Resubmitted Claims
A provider may resubmit a claim after the original claim was missing information or required additional documentation.
The resubmitted claim may receive a new claim number.
Its Event Type may show Resubmit, rather than Original.
Open both the original and resubmitted claims.
Check the service-line status. Adjudicated means the claim was processed.
Check the second claim's General Information for:
Event Sequence Number
Related Claim Number – identifies the original claim that was canceled.
Important: If the provider submits a completely new claim form instead of correcting the original, the system may assign a new claim number. The relationship appears under Related Claim Number. If the claim number stays the same, processing changes may appear in Claim Event History.
2. Finding Claims Applied to the Current-Year Deductible in ASET
Use this to identify how many claims applied toward the member's deductible for the current calendar year.
Navigation:
ASET → Claims → Claim Search.
Set the Date of Service range:
Start: January 1, [Year]
End: December 31, [Year]
Enable Deductible Only.
Click Search.
Only claims with deductible charges should appear.
Reminder: Check whether the member's plan is calendar-year or contract-year before interpreting the results.
3. Viewing Accumulators in Sirius
Use Sirius when you need to review previous plan-year deductible information or claims that may no longer be visible in ASET.
Navigation:
Open Sirius using the Sirius button from ASET.
Open the member's account.
Go to Affiliations and affiliate the account.
Click Membership at the top.
Select Accumulators (Number 7).
The accumulator page displays:
M – Medical
RX – Prescription
Select the correct account and plan:
Active plan – current coverage.
Terminated plan – previous coverage.
To filter the results:
Use the Plan Year dropdown on the left.
Select [Year].
Click Perform Action.
4. Viewing Claims Applied to the Deductible in Sirius
If you only need the accumulator amount, stop at the Accumulators page.
If you need to identify the actual claims applied to the deductible:
Select the correct Accumulator ID.
Choose the correct accumulator:
Individual or Family.
In-Network or Out-of-Network.
Scroll to the bottom to view the claims applied to that accumulator.
Important details:
Individual deductible is generally in the first table; family deductible is in the second.
The same plan year may appear more than once if the member's coverage started midyear. Check the effective dates.
Two entries may have the same Accumulator ID and amounts but different effective-date periods. They may represent the same plan-year accumulator.
Multiple rows with the same Claim ID may represent different service lines or CPT codes from one claim—not separate claims.
Compare the Sirius Claim ID in ASET with the Claim ID in Sirius to confirm they match.
Example: One claim may contain three CPT codes, each with a separate deductible amount. The three amounts add up to the total deductible responsibility for that claim.
5. When to Use ASET vs. Sirius
ASET: Check current claims and deductible information.
Sirius → Membership → Accumulators: Check accumulator balances and plan-year information.
Sirius → Accumulator ID: Identify which claims and service lines contributed to the deductible, especially for previous or terminated plan years.
QA / ZTP Reminder
Selecting the wrong claim, plan year, accumulator type, or network status can lead to incorrect deductible explanations. Misidentifying resubmitted claims or treating separate service lines as separate claims can also cause errors. Always verify the claim IDs, related claim number, event type, service-line status, and accumulator details. Incorrect information or navigation may result in QA failure or potential ZTP.


Viewing Claims in Sirius
DO NOT
Do not confuse Sirius Claim ID with the ASET Claim Number (ICN).
Claim ID = numeric.
Claim Number / ICN = alphanumeric.
Do not forget to affiliate the member's account every time you open Sirius.
Do not forget to click Filter after selecting a member or entering search details.
Do not confuse Claim Query (one specific claim) with Claim History (multiple claims).
Do not assume multiple rows mean multiple claims; one claim can have several CPT codes.
1. How to Find a Specific Claim – Claim Query
Navigation:
Open Sirius from ASET.
Affiliate the member's account.
Click Claim at the top.
Select Claim Query (Number 3).
Enter the correct identifier:
Claim ID: Enter the numeric Sirius Claim ID in the Claim ID field.
ASET Claim Number: Enter the alphanumeric number in the Claim Number ICN field.
Click Filter.
Verify the claim using the provider, Date of Service, charge amount, and paid amount.
Click the Claim ID to open the full claim details. Maximize the screen if needed.
2. How to View All Claims – Claim History
Navigation:
Open Sirius and affiliate the member's account.
From the Affiliations tab, click More.
Select Claim History (Number 8).
Set the number of records to 9999 to display more claims.
Use the search options to filter the claims.
To view the most recent claims first, change the Date of Service (DOS) arrangement to descending/recent first.
Switching to another dependent:
Go to the Search Options section.
Select the dependent from the Select Another Family Member dropdown.
Click Filter to load that person's claims.
3. Finding a Specific Claim Within Claim History
You can also search within Claim History:
Use the numeric Sirius Claim ID in the Claim ID field.
You can use Ctrl + F to locate a claim on the displayed page.
The search options also allow filtering by Claim ID or ICN.
4. Which Method Should You Use?
Claim Query: Best when you need to open one specific claim.
Claim History: Best when you need to review multiple claims or switch between dependents without reopening another Sirius screen.
Most claim information is available in ASET, but use Sirius when additional claim details or historical information are needed.
QA / ZTP Reminder
Using the wrong identifier, forgetting to affiliate, or failing to filter after changing search details may lead to incorrect claim results. Always verify the member, provider, DOS, and claim number before discussing claim information. Incorrect navigation or claim identification can cause QA failures or potential ZTP.


Manually Adjusted / Reprocessed Claims
DO NOT
Do not manually adjust claims as a regular customer service advocate. Tier 2 handles claim research and manual adjustments.
Do not assume every reprocessed claim was incorrectly processed; adjustments can be initiated by the provider, member, or system.
Do not explain unrelated claim changes unless the member asks or they are relevant to the inquiry.
Do not assume the original and updated EOB amounts should match.
Do not route every adjustment to a case; simple adjustments may be handled through a warm transfer to Tier 2.
1. Comparing the Original and Reprocessed Claims
Open both the original claim and the most recent claim in separate windows for easier comparison.
Changes between the original and latest claim are highlighted in yellow.
Received date, processed date, event type, and event sequence may change.
Focus on the financial changes:
Charge Amount
Reduction Amount
Allowed Amount
Health Plan Paid
Member Responsibility
Scroll down to the original claim's service line to identify why it was canceled or adjusted.
2. Example: Allowed Amount Recalculation
In the training example:
Original charge: $1,300 (unchanged).
Original allowed amount was calculated incorrectly.
Correct allowed amount became $627.
The reduction amount, plan payment, and member responsibility changed after reprocessing.
Member coinsurance was 20% after the deductible, changing the member's responsibility from approximately $121 to $125.
Key point: A change in the allowed amount can change both the health plan's payment and the member's responsibility.
3. Explaining Reprocessed Claims to Members
If the member asks why their responsibility changed, explain the recalculation clearly.
Suggested script:
“[Member Name], your claim was reprocessed because the allowed amount, or contracted rate, was recalculated. The updated allowed amount is [Updated Allowed Amount], compared with the original amount of [Original Allowed Amount]. Since your plan applies [Coinsurance Percentage] coinsurance after your deductible, your responsibility changed from [Original Responsibility] to [Updated Responsibility].”
If the member is upset:
Acknowledge their concern.
Explain what changed and why.
Reassure them that the purpose of reprocessing is to ensure the claim is processed correctly.
Explain the next step or available assistance.
4. When to Transfer to Tier 2
Simple claim adjustments: Warm transfer to Tier 2 for real-time review and adjustment.
Complex claims: Follow the applicable process and route a case when required.
Example of a simple adjustment: A PCP copay was incorrectly applied as a specialist copay.
Tier 2 handles claim research and manual adjustments; customer service advocates should not independently perform these adjustments.
QA / ZTP Reminder
Always compare the original and updated claim before explaining a change. Incorrectly explaining the allowed amount, plan payment, coinsurance, or member responsibility—or attempting an adjustment outside your role—can cause QA failures or potential ZTP.


Claim Reprocessing, Coverage Dates & Deductible Accumulation
DO NOT
Do not base coverage on the policy termination date alone. Check the Date of Service (DOS) against the member's coverage dates.
Do not assume a terminated member cannot have claims processed; providers may submit claims after termination.
Do not base deductible accumulation on Date of Service. Use the claim processing/status date.
Do not charge the full deductible if part of it has already been satisfied by previously processed claims.
Do not assume multiple service lines mean multiple claims.
Do not overlook the benefit code and service-line details when reviewing claim processing.
1. Coverage After Termination
Claims are processed according to the member's coverage on the Date of Service, not the date the claim was submitted.
If the service happened while coverage was active, the claim can still be processed under the member's benefits, even if submitted after termination.
Example: Coverage ended November 30, 2026. Services performed on or before that date may be covered according to plan benefits.
Services performed in December 2026 are outside that coverage period.
Providers may submit claims late or in bulk, so a terminated member may still have claims arriving afterward.
Member script:
“[Member Name], although your coverage ended on [Termination Date], your service was performed on [Date of Service], when your coverage was still active. Therefore, we can process the claim according to your benefits.”
2. Reprocessed Claim – Remark Codes and Service Lines
Review the updated claim's remark codes to understand the new processing result.
The service-line number may change after reprocessing (example: from 1 to 3.4).
The claim codes remain associated with their respective service lines.
Review the benefit code column beside the service-line number to identify the benefit applied.
3. Identifying the Correct Benefit for Services
Use the Knowledge Library (KL) to verify which benefit category applies.
Training examples:
CPT codes beginning with 7 – Radiology.
CPT codes beginning with 8 – Laboratory.
CPT codes beginning with 9 – Diagnostic testing.
Example: Echocardiography and myocardial strain imaging were classified as minor diagnostic services in the training example.
Always verify the actual code and applicable benefit using KL and compare it with the benefit applied on the claim.
4. How Deductible Accumulation Works
Deductible accumulation follows the claim processing/status date, not the Date of Service.
Claims submitted and processed first are applied to the deductible first.
Providers may submit older services later than newer services.
When a claim is processed, the system applies only the remaining deductible balance.
Once the deductible is satisfied, later-processed claims receive the applicable post-deductible benefits, even if their Date of Service was earlier.
Example:
Member deductible: $2,000.
Several claims are processed first and accumulate $400.
A later-processed claim has an allowed amount of $1,500.
Only the remaining $1,600 deductible balance can be applied—not the full amount of another claim if the deductible has already been satisfied.
Key point: A January service processed after other claims may not be applied to the deductible first. The processing order determines accumulation.
5. Checking Which Claims Satisfied the Deductible
ASET navigation:
Go to Claims → Claim Search.
Set the Date of Service range for the applicable year.
Enable Deductible Only.
Search and review the claims.
Compare their processing/status dates to understand the order in which they were applied.
Use the deductible accumulator and claim details to verify how much was applied to each claim. Do not rely on DOS to determine which claim satisfied the deductible first.
6. Learning Hub – Claim Images
Navigation:
Open Learning Hub.
Go to Claims.
Select the Claim Images tab.
The training will continue with the R5W framework (5 Ws) for understanding claim images.
QA / ZTP Reminder
Incorrectly determining coverage after termination, using DOS instead of processing date for deductible accumulation, or applying the wrong benefit category can result in incorrect member explanations and claim handling. Always verify coverage dates, processing dates, service-line details, and benefit codes. These mistakes can cause QA failures or potential ZTP.

Claim Images, Funding Arrangements & Claim Payments
DO NOT
Do not confuse UB-04 with CMS-1500.
Do not read revenue codes as individual CPT codes; one revenue code can contain multiple CPT codes.
Do not assume a claim payment went to the member; always check the Payee.
Do not assume a member is entitled to reimbursement just because they paid for a service. Check deductible, copay, and plan benefits.
Do not search for a payment without its Payment Number in View Payments.
Do not provide the payment assistance number to the member if the provider is the payee.
Do not assume a missing check image means the payment failed; it may have been sent electronically or not processed yet.
Do not close ASET if it may disconnect your Genesis call.
1. Claim Images – UB-04 and CMS-1500
Navigation:
Open the member's claim in ASET.
Go to Documents → EDI Claim Image.
Click the hyperlink to open the claim image.
UB-04 (CMS-1450): Facility claims.
CMS-1500: Physician/professional claims.
UB-04 – R5W Framework:
Who: Provider (top section) and patient (below).
What: Type of Bill and revenue codes.
Where: Facility setting; this example is an outpatient hospital.
When: From and Through dates (service dates).
Why: Diagnosis/ICD information.
Revenue codes:
Used by hospital-based facilities to bill services.
One revenue code can include multiple CPT codes.
The claim image may show the revenue code, description, and associated CPT codes.
Other resources: Learning Hub → Claims Advocacy Guides → alphabetical topics → F → Forms. Includes sample forms and other resources such as paid papers, appeals, international claims, and COVID testing forms.
Members may also submit reimbursement claims online by following the online process and uploading required documents.
2. Funding Arrangements
Navigation: ASET → Member Overview → Coverage Details → Funding Arrangement.
FI (Fully Insured): UnitedHealthcare collects premiums and is responsible for paying covered claims.
ASO (Administrative Services Only / Self-Funded): The employer funds the claims; UnitedHealthcare administers the plan.
MMP/MP: Policyholder pays claims up to a specified funding limit. Less commonly encountered in the training examples.
3. Payment Types
Check: Physical payment sent to the payee. Check status may show cashed, void, or returned, with a cashed date when applicable.
EFT/FWT: Electronic Funds Transfer/direct deposit; the common payment method.
Wire transfers and prepaid cards may exist for special circumstances but are less commonly used.
Important:
The Payee identifies who received the payment: member, provider, or another party.
If the provider was paid, the member must contact the provider about reimbursement from them.
If the member is the payee, assist with their payment inquiry.
Advocates do not initially issue claim payments. The system processes claims according to benefits. For check void/reissue requests, follow the applicable ticket process.
4. Finding Claim Payment Details
Payment information includes:
Process Date: When the claim was reviewed and payment decision made.
Issue Date: When payment was issued.
Paid Amount: Amount paid.
Payment Number: Unique payment transaction identifier.
Payee: Recipient of payment.
Payment Type: Check or EFT.
Payment Status: Payment progress/status.
Check Image: May show a scanned check copy, if applicable.
Navigation – View Payments:
Open the member's account.
Go to View Payments.
Enter the Payment Number.
Open the result to review payment details, payee, address, payment type, issue date, and related claims.
If the member does not know the Payment Number:
If they have a claim, open the claim → Payments tab → click the Payment Number hyperlink.
If it was a check, the Payment Number may appear on the check.
If it was EFT, check the member's bank transaction history.
If unavailable, ask for the claim's Date of Service and provider to help identify the payment. The member may need to contact their bank for transaction details.
5. Common Payment Questions
Who was paid? Check the Payee field.
Why is the check image unavailable? It may be an EFT payment or the check may not have been processed yet.
Payment questions assistance number: 620-6194 (verify the complete number in the system before using).
Only provide the payment assistance contact to members when the member is the payee, as applicable.
6. EFT / Missing Payment Handling
When a member calls about an expected EFT:
Listen: Understand the concern and ask probing questions.
Access the account: Open the relevant claim or payment.
Verify: Check the Payment Number, Series Designator, Payee, Payment Type, and Status.
Investigate: If no payment appears, consult the Finance-related Process Document for the correct escalation procedure.
Explain next steps: Tell the member what you will do and provide a case/reference number when applicable.
Important: Confirm the claim actually qualifies for payment. A claim may have applied toward the deductible or copay instead of generating reimbursement.
Member script:
“[Member Name], I'll review your claim and payment details to confirm whether a payment was issued and how it was sent. If further investigation is needed, I'll explain the next steps and provide a reference number when applicable.”
QA / ZTP Reminder
Always verify the claim, payment number, payee, payment type, and status before explaining or escalating a payment concern. Incorrectly promising reimbursement, directing members to the wrong party, or giving inaccurate EFT/check information can cause QA failures or potential ZTP.

Medical Claim Modifiers – Overview
DO NOT
Do not assume two claims with the same procedure code are identical; check for modifiers.
Do not ignore modifiers when reviewing claim details.
Do not guess what a modifier means; verify its official definition and supporting documentation.
Do not assume a modifier automatically guarantees payment or coverage.
1. What Are Modifiers?
Modifiers are additional codes submitted by providers to explain the circumstances surrounding a medical service.
They provide context about how, why, or under what conditions a service was performed.
Modifiers may indicate:
A service was performed differently than usual.
Special or unexpected circumstances occurred.
A procedure involved additional complexity or specific conditions.
2. Why Are Modifiers Important?
Modifiers help:
Explain the circumstances of a service.
Support accurate claim review and processing.
Distinguish services that may have the same procedure code but different circumstances.
Identify issues that may require further research.
3. Claim Processing Example
Two claims may contain:
The same procedure.
The same Date of Service.
Similar documentation.
However:
Claim A: Includes the required modifier.
Claim B: Does not include the required modifier.
The modifier may affect how the claim is reviewed and processed. Always check the modifier and its official definition before interpreting the claim.
QA / ZTP Reminder
Ignoring modifiers or incorrectly interpreting their meaning can lead to inaccurate claim explanations and processing decisions. Verify the modifier, supporting documentation, and official definition. Errors may result in QA failure or potential ZTP.

Balance Billing
DO NOT
Do not assume every amount above Patient Responsibility is valid balance billing. Research first.
Do not assume an in-network provider can balance bill; verify the reason and applicable rules.
Do not assume an out-of-network provider can always balance bill; some services and state laws prohibit it.
Do not treat a member disagreement with claim processing as a balance billing issue.
Do not open a duplicate case if an existing case is still being worked on.
Do not forget to use Auto Documentation and document all relevant details.
1. What Is Balance Billing?
Balance billing occurs when a provider bills the member more than the total Patient Responsibility shown in the processed claim.
Check Claim Details → Member Responsibility to identify the amount the member should pay under the processed claim.
Compare it with the amount the provider billed the member.
Any amount above the stated Patient Responsibility may be balance billing, but it is not automatically valid or invalid.
Members usually receive provider bills directly, so the advocate must research whether the additional charge is allowed.
2. Valid vs. Invalid Balance Billing
In-network provider: Typically cannot balance bill. Investigate possible pre-certification issues, benefit exhaustion, or other exceptions.
Out-of-network / non-participating provider: May typically bill the member for non-covered amounts, but verify applicable state laws and service-specific protections, including surprise billing restrictions.
Signed consent: If the member signed an applicable consent form agreeing to pay for non-covered services, the additional charge may be valid. Verify the document and circumstances.
Benefit exhaustion: Check whether the member has already used the available benefit.
Pre-certification: If required authorization is missing, review the applicable process document to determine the denial reason and whether the amount is the member's or provider's responsibility.
3. Balance Billing Research Checklist
Follow this order:
1. Claim on file
Check whether the provider submitted the claim and whether it has been processed.
If no claim is on file, explain that the bill has not yet been processed under the member's benefits.
Contact the provider and request that they submit the claim to the insurance.
2. Provider status
Verify whether the provider is in-network or out-of-network.
Research applicable balance billing rules and exceptions.
3. Pre-certification status
Check whether prior authorization was required and obtained.
If missing, review the process document for the correct next steps.
4. Benefit limits
Verify whether the member exhausted the applicable benefit.
Determine whether the additional charge is the member's or provider's responsibility.
5. Documentation and follow-up
Use Auto Documentation and document the conversation.
If routing is required, include all necessary information for the back-office team and document the expected follow-up.
4. Appeals vs. Balance Billing
Know the difference:
Balance billing issue: Provider bills the member more than the processed claim's Patient Responsibility. Research whether the provider's additional charge is valid.
Member appeal: Member disagrees with how the claim was processed or with the benefits applied, even when the provider billed the correct amount.
Provider appeal: If the provider disagrees with the claim payment or processing, the provider may submit an appeal.
If the member disagrees with the benefits applied, it is a claim/benefit appeal issue—not automatically balance billing.
5. Best Practices
Double-check claim details: Verify dates, provider status, payment details, and Patient Responsibility.
Review case history: Search for an existing case about the same issue. If one is still open, update its notes and provide the member with its status instead of creating a duplicate.
Use Auto Documentation: Select all applicable checkboxes for the topics discussed.
Communicate clearly: Explain the claim outcome and the member's responsibility using simple, direct language.
Research before taking action: Confirm whether the provider's bill is correct before advising the member or contacting the provider.
General Member Scripts
No claim on file:
“After reviewing your account, I’m unable to locate a processed claim for this bill. The provider may not have submitted it to your insurance yet. I recommend contacting [Provider] and requesting that they submit the claim so your benefits can be applied.”
Explaining Patient Responsibility:
“Based on the processed claim, your responsibility is [Amount]. Since the bill you received is [Billed Amount], I’ll need to review the additional charge and verify whether it is appropriate under your plan.”
Existing case:
“I can see that your concern is already being reviewed under case [Case Number]. I’ll add the details from our conversation to the existing case to avoid creating a duplicate request.”
QA / ZTP Reminder: Incorrectly identifying balance billing, overlooking provider network status, authorization requirements, benefit limits, or state protections can lead to incorrect guidance and resolution. Duplicate cases, missing documentation, and failure to follow up can also result in QA errors and potential ZTP.
State-Specific Balance Billing Rules
DO NOT
Do not assume every out-of-network provider can balance bill. Check state laws and service-specific protections.
Do not confuse balance billing with surprise billing.
Do not assume member consent is required for every out-of-network balance billing situation.
Do not assume a member has out-of-network benefits.
Do not make assumptions when state-specific guidance is unclear. Follow the latest process document and consult Compliance/Legal when needed.
1. Member Used an Out-of-Network Provider and Disagrees with Processing
Scenario: A member knowingly used an out-of-network provider and is dissatisfied with the claim processing.
Next step: Offer appeal rights and check case history.
If the provider's billing is valid under the plan and applicable state rules, explain the member's appeal options if they disagree with claim processing.
Check for an existing case before creating a new one.
2. Balance Billing vs. Surprise Billing
Balance billing: An out-of-network provider bills the member for the difference between the provider's charge and the amount allowed/paid by the plan.
Surprise billing: The member receives out-of-network services in certain protected situations, such as emergencies or situations where the member could not reasonably choose an in-network provider.
Example:
Provider charge: $300
Plan's allowed amount: $50
Difference: $250
An out-of-network provider may generally bill the member for the $250 difference, unless state or federal protections prohibit it.
3. State-Specific Protections
State A – Balance Billing Restrictions: Some states protect members from out-of-network balance billing for specific services. Verify whether the member's state and service qualify.
State B – Surprise Billing Protections: Certain situations, such as emergency services or situations where members cannot reasonably select an in-network provider, may be protected. Applicable consent requirements and exceptions must be verified.
Important: A provider being out-of-network does not automatically mean balance billing is allowed. Check the applicable state and service rules.
4. No Out-of-Network Benefits vs. Balance Billing
These are different situations:
No out-of-network benefits: If the plan only covers in-network services, the member may be responsible for out-of-network services according to the plan. This is not automatically a balance billing issue.
Out-of-network benefits available: The provider may bill the member for amounts beyond the plan's allowed payment, subject to applicable state and federal protections.
5. General Guidance for State Rules
Always check the latest process document for the applicable state and service.
If guidance is unclear or unavailable, consult the appropriate Compliance or Legal resources.
Document the steps taken to verify the rules.
Do not rely solely on what the member or provider says.
Regulations can change, so use the current approved guidance rather than assumptions.
QA / ZTP Reminder
Incorrectly applying state laws, confusing balance billing with surprise billing, or overlooking protected services can result in improper member billing guidance, complaints, and compliance issues. Failure to follow the latest process documents or document research may cause QA errors and potential ZTP.


