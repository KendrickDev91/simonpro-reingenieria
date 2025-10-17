<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "contacto_subareainfo.php" ?>
<?php include "userfn7.php" ?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php

// Create page object
$contacto_subarea_edit = new ccontacto_subarea_edit();
$Page =& $contacto_subarea_edit;

// Page init
$contacto_subarea_edit->Page_Init();

// Page main
$contacto_subarea_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var contacto_subarea_edit = new ew_Page("contacto_subarea_edit");

// page properties
contacto_subarea_edit.PageID = "edit"; // page ID
contacto_subarea_edit.FormID = "fcontacto_subareaedit"; // form ID
var EW_PAGE_ID = contacto_subarea_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
contacto_subarea_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_csa_car_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($contacto_subarea->csa_car_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_csa_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($contacto_subarea->csa_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
contacto_subarea_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
contacto_subarea_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
contacto_subarea_edit.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $contacto_subarea->TableCaption() ?><br><br>
<a href="<?php echo $contacto_subarea->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$contacto_subarea_edit->ShowMessage();
?>
<form name="fcontacto_subareaedit" id="fcontacto_subareaedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return contacto_subarea_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="contacto_subarea">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($contacto_subarea->csa_cod->Visible) { // csa_cod ?>
	<tr<?php echo $contacto_subarea->csa_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subarea->csa_cod->FldCaption() ?></td>
		<td<?php echo $contacto_subarea->csa_cod->CellAttributes() ?>><span id="el_csa_cod">
<div<?php echo $contacto_subarea->csa_cod->ViewAttributes() ?>><?php echo $contacto_subarea->csa_cod->EditValue ?></div><input type="hidden" name="x_csa_cod" id="x_csa_cod" value="<?php echo ew_HtmlEncode($contacto_subarea->csa_cod->CurrentValue) ?>">
</span><?php echo $contacto_subarea->csa_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($contacto_subarea->csa_car_cod->Visible) { // csa_car_cod ?>
	<tr<?php echo $contacto_subarea->csa_car_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subarea->csa_car_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $contacto_subarea->csa_car_cod->CellAttributes() ?>><span id="el_csa_car_cod">
<select id="x_csa_car_cod" name="x_csa_car_cod" title="<?php echo $contacto_subarea->csa_car_cod->FldTitle() ?>"<?php echo $contacto_subarea->csa_car_cod->EditAttributes() ?>>
<?php
if (is_array($contacto_subarea->csa_car_cod->EditValue)) {
	$arwrk = $contacto_subarea->csa_car_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($contacto_subarea->csa_car_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
		if ($selwrk <> "") $emptywrk = FALSE;
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $arwrk[$rowcntwrk][1] ?>
</option>
<?php
	}
}
?>
</select>
<?php
$sSqlWrk = "SELECT `car_cod`, `car_nom`, '' AS Disp2Fld FROM `contacto_area`";
$sWhereWrk = "";
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
$sSqlWrk = TEAencrypt($sSqlWrk, EW_RANDOM_KEY);
?>
<input type="hidden" name="s_x_csa_car_cod" id="s_x_csa_car_cod" value="<?php echo $sSqlWrk; ?>">
<input type="hidden" name="lft_x_csa_car_cod" id="lft_x_csa_car_cod" value="">
</span><?php echo $contacto_subarea->csa_car_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($contacto_subarea->csa_nom->Visible) { // csa_nom ?>
	<tr<?php echo $contacto_subarea->csa_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subarea->csa_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $contacto_subarea->csa_nom->CellAttributes() ?>><span id="el_csa_nom">
<input type="text" name="x_csa_nom" id="x_csa_nom" title="<?php echo $contacto_subarea->csa_nom->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $contacto_subarea->csa_nom->EditValue ?>"<?php echo $contacto_subarea->csa_nom->EditAttributes() ?>>
</span><?php echo $contacto_subarea->csa_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($contacto_subarea->csa_des->Visible) { // csa_des ?>
	<tr<?php echo $contacto_subarea->csa_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subarea->csa_des->FldCaption() ?></td>
		<td<?php echo $contacto_subarea->csa_des->CellAttributes() ?>><span id="el_csa_des">
<input type="text" name="x_csa_des" id="x_csa_des" title="<?php echo $contacto_subarea->csa_des->FldTitle() ?>" size="30" maxlength="250" value="<?php echo $contacto_subarea->csa_des->EditValue ?>"<?php echo $contacto_subarea->csa_des->EditAttributes() ?>>
</span><?php echo $contacto_subarea->csa_des->CustomMsg ?></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="btnAction" id="btnAction" value="<?php echo ew_BtnCaption($Language->Phrase("EditBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--
ew_UpdateOpts([['x_csa_car_cod','x_csa_car_cod',false]]);

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$contacto_subarea_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class ccontacto_subarea_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'contacto_subarea';

	// Page object name
	var $PageObjName = 'contacto_subarea_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $contacto_subarea;
		if ($contacto_subarea->UseTokenInUrl) $PageUrl .= "t=" . $contacto_subarea->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		if (@$_SESSION[EW_SESSION_MESSAGE] <> "") { // Append
			$_SESSION[EW_SESSION_MESSAGE] .= "<br>" . $v;
		} else {
			$_SESSION[EW_SESSION_MESSAGE] = $v;
		}
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage);
		if ($sMessage <> "") { // Message in Session, display
			echo "<p><span class=\"ewMessage\">" . $sMessage . "</span></p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $contacto_subarea;
		if ($contacto_subarea->UseTokenInUrl) {
			if ($objForm)
				return ($contacto_subarea->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($contacto_subarea->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccontacto_subarea_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (contacto_subarea)
		$GLOBALS["contacto_subarea"] = new ccontacto_subarea();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'contacto_subarea', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $contacto_subarea;

		// Create form object
		$objForm = new cFormObj();

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}
	var $sDbMasterFilter;
	var $sDbDetailFilter;

	// 
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError, $contacto_subarea;

		// Load key from QueryString
		if (@$_GET["csa_cod"] <> "")
			$contacto_subarea->csa_cod->setQueryStringValue($_GET["csa_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$contacto_subarea->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$contacto_subarea->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$contacto_subarea->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$contacto_subarea->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($contacto_subarea->csa_cod->CurrentValue == "")
			$this->Page_Terminate("contacto_subarealist.php"); // Invalid key, return to list
		switch ($contacto_subarea->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("contacto_subarealist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$contacto_subarea->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $contacto_subarea->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$contacto_subarea->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$contacto_subarea->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $contacto_subarea;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $contacto_subarea;
		$contacto_subarea->csa_cod->setFormValue($objForm->GetValue("x_csa_cod"));
		$contacto_subarea->csa_car_cod->setFormValue($objForm->GetValue("x_csa_car_cod"));
		$contacto_subarea->csa_nom->setFormValue($objForm->GetValue("x_csa_nom"));
		$contacto_subarea->csa_des->setFormValue($objForm->GetValue("x_csa_des"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $contacto_subarea;
		$this->LoadRow();
		$contacto_subarea->csa_cod->CurrentValue = $contacto_subarea->csa_cod->FormValue;
		$contacto_subarea->csa_car_cod->CurrentValue = $contacto_subarea->csa_car_cod->FormValue;
		$contacto_subarea->csa_nom->CurrentValue = $contacto_subarea->csa_nom->FormValue;
		$contacto_subarea->csa_des->CurrentValue = $contacto_subarea->csa_des->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $contacto_subarea;
		$sFilter = $contacto_subarea->KeyFilter();

		// Call Row Selecting event
		$contacto_subarea->Row_Selecting($sFilter);

		// Load SQL based on filter
		$contacto_subarea->CurrentFilter = $sFilter;
		$sSql = $contacto_subarea->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$contacto_subarea->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $contacto_subarea;
		$contacto_subarea->csa_cod->setDbValue($rs->fields('csa_cod'));
		$contacto_subarea->csa_car_cod->setDbValue($rs->fields('csa_car_cod'));
		$contacto_subarea->csa_nom->setDbValue($rs->fields('csa_nom'));
		$contacto_subarea->csa_des->setDbValue($rs->fields('csa_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $contacto_subarea;

		// Initialize URLs
		// Call Row_Rendering event

		$contacto_subarea->Row_Rendering();

		// Common render codes for all row types
		// csa_cod

		$contacto_subarea->csa_cod->CellCssStyle = ""; $contacto_subarea->csa_cod->CellCssClass = "";
		$contacto_subarea->csa_cod->CellAttrs = array(); $contacto_subarea->csa_cod->ViewAttrs = array(); $contacto_subarea->csa_cod->EditAttrs = array();

		// csa_car_cod
		$contacto_subarea->csa_car_cod->CellCssStyle = ""; $contacto_subarea->csa_car_cod->CellCssClass = "";
		$contacto_subarea->csa_car_cod->CellAttrs = array(); $contacto_subarea->csa_car_cod->ViewAttrs = array(); $contacto_subarea->csa_car_cod->EditAttrs = array();

		// csa_nom
		$contacto_subarea->csa_nom->CellCssStyle = ""; $contacto_subarea->csa_nom->CellCssClass = "";
		$contacto_subarea->csa_nom->CellAttrs = array(); $contacto_subarea->csa_nom->ViewAttrs = array(); $contacto_subarea->csa_nom->EditAttrs = array();

		// csa_des
		$contacto_subarea->csa_des->CellCssStyle = ""; $contacto_subarea->csa_des->CellCssClass = "";
		$contacto_subarea->csa_des->CellAttrs = array(); $contacto_subarea->csa_des->ViewAttrs = array(); $contacto_subarea->csa_des->EditAttrs = array();
		if ($contacto_subarea->RowType == EW_ROWTYPE_VIEW) { // View row

			// csa_cod
			$contacto_subarea->csa_cod->ViewValue = $contacto_subarea->csa_cod->CurrentValue;
			$contacto_subarea->csa_cod->CssStyle = "";
			$contacto_subarea->csa_cod->CssClass = "";
			$contacto_subarea->csa_cod->ViewCustomAttributes = "";

			// csa_car_cod
			if (strval($contacto_subarea->csa_car_cod->CurrentValue) <> "") {
				$sFilterWrk = "`car_cod` = " . ew_AdjustSql($contacto_subarea->csa_car_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `car_nom` FROM `contacto_area`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$contacto_subarea->csa_car_cod->ViewValue = $rswrk->fields('car_nom');
					$rswrk->Close();
				} else {
					$contacto_subarea->csa_car_cod->ViewValue = $contacto_subarea->csa_car_cod->CurrentValue;
				}
			} else {
				$contacto_subarea->csa_car_cod->ViewValue = NULL;
			}
			$contacto_subarea->csa_car_cod->CssStyle = "";
			$contacto_subarea->csa_car_cod->CssClass = "";
			$contacto_subarea->csa_car_cod->ViewCustomAttributes = "";

			// csa_nom
			$contacto_subarea->csa_nom->ViewValue = $contacto_subarea->csa_nom->CurrentValue;
			$contacto_subarea->csa_nom->CssStyle = "";
			$contacto_subarea->csa_nom->CssClass = "";
			$contacto_subarea->csa_nom->ViewCustomAttributes = "";

			// csa_des
			$contacto_subarea->csa_des->ViewValue = $contacto_subarea->csa_des->CurrentValue;
			$contacto_subarea->csa_des->CssStyle = "";
			$contacto_subarea->csa_des->CssClass = "";
			$contacto_subarea->csa_des->ViewCustomAttributes = "";

			// csa_cod
			$contacto_subarea->csa_cod->HrefValue = "";
			$contacto_subarea->csa_cod->TooltipValue = "";

			// csa_car_cod
			$contacto_subarea->csa_car_cod->HrefValue = "";
			$contacto_subarea->csa_car_cod->TooltipValue = "";

			// csa_nom
			$contacto_subarea->csa_nom->HrefValue = "";
			$contacto_subarea->csa_nom->TooltipValue = "";

			// csa_des
			$contacto_subarea->csa_des->HrefValue = "";
			$contacto_subarea->csa_des->TooltipValue = "";
		} elseif ($contacto_subarea->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// csa_cod
			$contacto_subarea->csa_cod->EditCustomAttributes = "";
			$contacto_subarea->csa_cod->EditValue = $contacto_subarea->csa_cod->CurrentValue;
			$contacto_subarea->csa_cod->CssStyle = "";
			$contacto_subarea->csa_cod->CssClass = "";
			$contacto_subarea->csa_cod->ViewCustomAttributes = "";

			// csa_car_cod
			$contacto_subarea->csa_car_cod->EditCustomAttributes = "";
			if (trim(strval($contacto_subarea->csa_car_cod->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`car_cod` = " . ew_AdjustSql($contacto_subarea->csa_car_cod->CurrentValue) . "";
			}
			$sSqlWrk = "SELECT `car_cod`, `car_nom`, '' AS Disp2Fld, '' AS SelectFilterFld FROM `contacto_area`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect")));
			$contacto_subarea->csa_car_cod->EditValue = $arwrk;

			// csa_nom
			$contacto_subarea->csa_nom->EditCustomAttributes = "";
			$contacto_subarea->csa_nom->EditValue = ew_HtmlEncode($contacto_subarea->csa_nom->CurrentValue);

			// csa_des
			$contacto_subarea->csa_des->EditCustomAttributes = "";
			$contacto_subarea->csa_des->EditValue = ew_HtmlEncode($contacto_subarea->csa_des->CurrentValue);

			// Edit refer script
			// csa_cod

			$contacto_subarea->csa_cod->HrefValue = "";

			// csa_car_cod
			$contacto_subarea->csa_car_cod->HrefValue = "";

			// csa_nom
			$contacto_subarea->csa_nom->HrefValue = "";

			// csa_des
			$contacto_subarea->csa_des->HrefValue = "";
		}

		// Call Row Rendered event
		if ($contacto_subarea->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$contacto_subarea->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $contacto_subarea;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($contacto_subarea->csa_car_cod->FormValue) && $contacto_subarea->csa_car_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $contacto_subarea->csa_car_cod->FldCaption();
		}
		if (!is_null($contacto_subarea->csa_nom->FormValue) && $contacto_subarea->csa_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $contacto_subarea->csa_nom->FldCaption();
		}

		// Return validate result
		$ValidateForm = ($gsFormError == "");

		// Call Form_CustomValidate event
		$sFormCustomError = "";
		$ValidateForm = $ValidateForm && $this->Form_CustomValidate($sFormCustomError);
		if ($sFormCustomError <> "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $sFormCustomError;
		}
		return $ValidateForm;
	}

	// Update record based on key values
	function EditRow() {
		global $conn, $Security, $Language, $contacto_subarea;
		$sFilter = $contacto_subarea->KeyFilter();
		$contacto_subarea->CurrentFilter = $sFilter;
		$sSql = $contacto_subarea->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE)
			return FALSE;
		if ($rs->EOF) {
			$EditRow = FALSE; // Update Failed
		} else {

			// Save old values
			$rsold =& $rs->fields;
			$rsnew = array();

			// csa_car_cod
			$contacto_subarea->csa_car_cod->SetDbValueDef($rsnew, $contacto_subarea->csa_car_cod->CurrentValue, 0, FALSE);

			// csa_nom
			$contacto_subarea->csa_nom->SetDbValueDef($rsnew, $contacto_subarea->csa_nom->CurrentValue, "", FALSE);

			// csa_des
			$contacto_subarea->csa_des->SetDbValueDef($rsnew, $contacto_subarea->csa_des->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $contacto_subarea->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($contacto_subarea->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($contacto_subarea->CancelMessage <> "") {
					$this->setMessage($contacto_subarea->CancelMessage);
					$contacto_subarea->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$contacto_subarea->Row_Updated($rsold, $rsnew);
		$rs->Close();
		return $EditRow;
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	function Message_Showing(&$msg) {

		// Example:
		//$msg = "your new message";

	}

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}
}
?>
