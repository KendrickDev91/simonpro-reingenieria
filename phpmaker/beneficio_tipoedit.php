<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "beneficio_tipoinfo.php" ?>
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
$beneficio_tipo_edit = new cbeneficio_tipo_edit();
$Page =& $beneficio_tipo_edit;

// Page init
$beneficio_tipo_edit->Page_Init();

// Page main
$beneficio_tipo_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var beneficio_tipo_edit = new ew_Page("beneficio_tipo_edit");

// page properties
beneficio_tipo_edit.PageID = "edit"; // page ID
beneficio_tipo_edit.FormID = "fbeneficio_tipoedit"; // form ID
var EW_PAGE_ID = beneficio_tipo_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
beneficio_tipo_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_bti_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($beneficio_tipo->bti_nom->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_bti_uni_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($beneficio_tipo->bti_uni_cod->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
beneficio_tipo_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
beneficio_tipo_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
beneficio_tipo_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $beneficio_tipo->TableCaption() ?><br><br>
<a href="<?php echo $beneficio_tipo->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$beneficio_tipo_edit->ShowMessage();
?>
<form name="fbeneficio_tipoedit" id="fbeneficio_tipoedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return beneficio_tipo_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="beneficio_tipo">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($beneficio_tipo->bti_cod->Visible) { // bti_cod ?>
	<tr<?php echo $beneficio_tipo->bti_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $beneficio_tipo->bti_cod->FldCaption() ?></td>
		<td<?php echo $beneficio_tipo->bti_cod->CellAttributes() ?>><span id="el_bti_cod">
<div<?php echo $beneficio_tipo->bti_cod->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_cod->EditValue ?></div><input type="hidden" name="x_bti_cod" id="x_bti_cod" value="<?php echo ew_HtmlEncode($beneficio_tipo->bti_cod->CurrentValue) ?>">
</span><?php echo $beneficio_tipo->bti_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($beneficio_tipo->bti_nom->Visible) { // bti_nom ?>
	<tr<?php echo $beneficio_tipo->bti_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $beneficio_tipo->bti_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $beneficio_tipo->bti_nom->CellAttributes() ?>><span id="el_bti_nom">
<input type="text" name="x_bti_nom" id="x_bti_nom" title="<?php echo $beneficio_tipo->bti_nom->FldTitle() ?>" size="30" maxlength="150" value="<?php echo $beneficio_tipo->bti_nom->EditValue ?>"<?php echo $beneficio_tipo->bti_nom->EditAttributes() ?>>
</span><?php echo $beneficio_tipo->bti_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($beneficio_tipo->bti_des->Visible) { // bti_des ?>
	<tr<?php echo $beneficio_tipo->bti_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $beneficio_tipo->bti_des->FldCaption() ?></td>
		<td<?php echo $beneficio_tipo->bti_des->CellAttributes() ?>><span id="el_bti_des">
<input type="text" name="x_bti_des" id="x_bti_des" title="<?php echo $beneficio_tipo->bti_des->FldTitle() ?>" size="30" maxlength="250" value="<?php echo $beneficio_tipo->bti_des->EditValue ?>"<?php echo $beneficio_tipo->bti_des->EditAttributes() ?>>
</span><?php echo $beneficio_tipo->bti_des->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($beneficio_tipo->bti_obs->Visible) { // bti_obs ?>
	<tr<?php echo $beneficio_tipo->bti_obs->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $beneficio_tipo->bti_obs->FldCaption() ?></td>
		<td<?php echo $beneficio_tipo->bti_obs->CellAttributes() ?>><span id="el_bti_obs">
<textarea name="x_bti_obs" id="x_bti_obs" title="<?php echo $beneficio_tipo->bti_obs->FldTitle() ?>" cols="35" rows="4"<?php echo $beneficio_tipo->bti_obs->EditAttributes() ?>><?php echo $beneficio_tipo->bti_obs->EditValue ?></textarea>
</span><?php echo $beneficio_tipo->bti_obs->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($beneficio_tipo->bti_uni_cod->Visible) { // bti_uni_cod ?>
	<tr<?php echo $beneficio_tipo->bti_uni_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $beneficio_tipo->bti_uni_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $beneficio_tipo->bti_uni_cod->CellAttributes() ?>><span id="el_bti_uni_cod">
<select id="x_bti_uni_cod" name="x_bti_uni_cod" title="<?php echo $beneficio_tipo->bti_uni_cod->FldTitle() ?>"<?php echo $beneficio_tipo->bti_uni_cod->EditAttributes() ?>>
<?php
if (is_array($beneficio_tipo->bti_uni_cod->EditValue)) {
	$arwrk = $beneficio_tipo->bti_uni_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($beneficio_tipo->bti_uni_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
</span><?php echo $beneficio_tipo->bti_uni_cod->CustomMsg ?></td>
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

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$beneficio_tipo_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class cbeneficio_tipo_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'beneficio_tipo';

	// Page object name
	var $PageObjName = 'beneficio_tipo_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $beneficio_tipo;
		if ($beneficio_tipo->UseTokenInUrl) $PageUrl .= "t=" . $beneficio_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $beneficio_tipo;
		if ($beneficio_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($beneficio_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($beneficio_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cbeneficio_tipo_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (beneficio_tipo)
		$GLOBALS["beneficio_tipo"] = new cbeneficio_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'beneficio_tipo', TRUE);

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
		global $beneficio_tipo;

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
		global $objForm, $Language, $gsFormError, $beneficio_tipo;

		// Load key from QueryString
		if (@$_GET["bti_cod"] <> "")
			$beneficio_tipo->bti_cod->setQueryStringValue($_GET["bti_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$beneficio_tipo->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$beneficio_tipo->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$beneficio_tipo->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$beneficio_tipo->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($beneficio_tipo->bti_cod->CurrentValue == "")
			$this->Page_Terminate("beneficio_tipolist.php"); // Invalid key, return to list
		switch ($beneficio_tipo->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("beneficio_tipolist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$beneficio_tipo->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $beneficio_tipo->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$beneficio_tipo->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$beneficio_tipo->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $beneficio_tipo;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $beneficio_tipo;
		$beneficio_tipo->bti_cod->setFormValue($objForm->GetValue("x_bti_cod"));
		$beneficio_tipo->bti_nom->setFormValue($objForm->GetValue("x_bti_nom"));
		$beneficio_tipo->bti_des->setFormValue($objForm->GetValue("x_bti_des"));
		$beneficio_tipo->bti_obs->setFormValue($objForm->GetValue("x_bti_obs"));
		$beneficio_tipo->bti_uni_cod->setFormValue($objForm->GetValue("x_bti_uni_cod"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $beneficio_tipo;
		$this->LoadRow();
		$beneficio_tipo->bti_cod->CurrentValue = $beneficio_tipo->bti_cod->FormValue;
		$beneficio_tipo->bti_nom->CurrentValue = $beneficio_tipo->bti_nom->FormValue;
		$beneficio_tipo->bti_des->CurrentValue = $beneficio_tipo->bti_des->FormValue;
		$beneficio_tipo->bti_obs->CurrentValue = $beneficio_tipo->bti_obs->FormValue;
		$beneficio_tipo->bti_uni_cod->CurrentValue = $beneficio_tipo->bti_uni_cod->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $beneficio_tipo;
		$sFilter = $beneficio_tipo->KeyFilter();

		// Call Row Selecting event
		$beneficio_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$beneficio_tipo->CurrentFilter = $sFilter;
		$sSql = $beneficio_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$beneficio_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $beneficio_tipo;
		$beneficio_tipo->bti_cod->setDbValue($rs->fields('bti_cod'));
		$beneficio_tipo->bti_nom->setDbValue($rs->fields('bti_nom'));
		$beneficio_tipo->bti_des->setDbValue($rs->fields('bti_des'));
		$beneficio_tipo->bti_obs->setDbValue($rs->fields('bti_obs'));
		$beneficio_tipo->bti_uni_cod->setDbValue($rs->fields('bti_uni_cod'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $beneficio_tipo;

		// Initialize URLs
		// Call Row_Rendering event

		$beneficio_tipo->Row_Rendering();

		// Common render codes for all row types
		// bti_cod

		$beneficio_tipo->bti_cod->CellCssStyle = ""; $beneficio_tipo->bti_cod->CellCssClass = "";
		$beneficio_tipo->bti_cod->CellAttrs = array(); $beneficio_tipo->bti_cod->ViewAttrs = array(); $beneficio_tipo->bti_cod->EditAttrs = array();

		// bti_nom
		$beneficio_tipo->bti_nom->CellCssStyle = ""; $beneficio_tipo->bti_nom->CellCssClass = "";
		$beneficio_tipo->bti_nom->CellAttrs = array(); $beneficio_tipo->bti_nom->ViewAttrs = array(); $beneficio_tipo->bti_nom->EditAttrs = array();

		// bti_des
		$beneficio_tipo->bti_des->CellCssStyle = ""; $beneficio_tipo->bti_des->CellCssClass = "";
		$beneficio_tipo->bti_des->CellAttrs = array(); $beneficio_tipo->bti_des->ViewAttrs = array(); $beneficio_tipo->bti_des->EditAttrs = array();

		// bti_obs
		$beneficio_tipo->bti_obs->CellCssStyle = ""; $beneficio_tipo->bti_obs->CellCssClass = "";
		$beneficio_tipo->bti_obs->CellAttrs = array(); $beneficio_tipo->bti_obs->ViewAttrs = array(); $beneficio_tipo->bti_obs->EditAttrs = array();

		// bti_uni_cod
		$beneficio_tipo->bti_uni_cod->CellCssStyle = ""; $beneficio_tipo->bti_uni_cod->CellCssClass = "";
		$beneficio_tipo->bti_uni_cod->CellAttrs = array(); $beneficio_tipo->bti_uni_cod->ViewAttrs = array(); $beneficio_tipo->bti_uni_cod->EditAttrs = array();
		if ($beneficio_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// bti_cod
			$beneficio_tipo->bti_cod->ViewValue = $beneficio_tipo->bti_cod->CurrentValue;
			$beneficio_tipo->bti_cod->CssStyle = "";
			$beneficio_tipo->bti_cod->CssClass = "";
			$beneficio_tipo->bti_cod->ViewCustomAttributes = "";

			// bti_nom
			$beneficio_tipo->bti_nom->ViewValue = $beneficio_tipo->bti_nom->CurrentValue;
			$beneficio_tipo->bti_nom->CssStyle = "";
			$beneficio_tipo->bti_nom->CssClass = "";
			$beneficio_tipo->bti_nom->ViewCustomAttributes = "";

			// bti_des
			$beneficio_tipo->bti_des->ViewValue = $beneficio_tipo->bti_des->CurrentValue;
			$beneficio_tipo->bti_des->CssStyle = "";
			$beneficio_tipo->bti_des->CssClass = "";
			$beneficio_tipo->bti_des->ViewCustomAttributes = "";

			// bti_obs
			$beneficio_tipo->bti_obs->ViewValue = $beneficio_tipo->bti_obs->CurrentValue;
			$beneficio_tipo->bti_obs->CssStyle = "";
			$beneficio_tipo->bti_obs->CssClass = "";
			$beneficio_tipo->bti_obs->ViewCustomAttributes = "";

			// bti_uni_cod
			if (strval($beneficio_tipo->bti_uni_cod->CurrentValue) <> "") {
				$sFilterWrk = "`uni_cod` = " . ew_AdjustSql($beneficio_tipo->bti_uni_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `uni_nom` FROM `unidad`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$beneficio_tipo->bti_uni_cod->ViewValue = $rswrk->fields('uni_nom');
					$rswrk->Close();
				} else {
					$beneficio_tipo->bti_uni_cod->ViewValue = $beneficio_tipo->bti_uni_cod->CurrentValue;
				}
			} else {
				$beneficio_tipo->bti_uni_cod->ViewValue = NULL;
			}
			$beneficio_tipo->bti_uni_cod->CssStyle = "";
			$beneficio_tipo->bti_uni_cod->CssClass = "";
			$beneficio_tipo->bti_uni_cod->ViewCustomAttributes = "";

			// bti_cod
			$beneficio_tipo->bti_cod->HrefValue = "";
			$beneficio_tipo->bti_cod->TooltipValue = "";

			// bti_nom
			$beneficio_tipo->bti_nom->HrefValue = "";
			$beneficio_tipo->bti_nom->TooltipValue = "";

			// bti_des
			$beneficio_tipo->bti_des->HrefValue = "";
			$beneficio_tipo->bti_des->TooltipValue = "";

			// bti_obs
			$beneficio_tipo->bti_obs->HrefValue = "";
			$beneficio_tipo->bti_obs->TooltipValue = "";

			// bti_uni_cod
			$beneficio_tipo->bti_uni_cod->HrefValue = "";
			$beneficio_tipo->bti_uni_cod->TooltipValue = "";
		} elseif ($beneficio_tipo->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// bti_cod
			$beneficio_tipo->bti_cod->EditCustomAttributes = "";
			$beneficio_tipo->bti_cod->EditValue = $beneficio_tipo->bti_cod->CurrentValue;
			$beneficio_tipo->bti_cod->CssStyle = "";
			$beneficio_tipo->bti_cod->CssClass = "";
			$beneficio_tipo->bti_cod->ViewCustomAttributes = "";

			// bti_nom
			$beneficio_tipo->bti_nom->EditCustomAttributes = "";
			$beneficio_tipo->bti_nom->EditValue = ew_HtmlEncode($beneficio_tipo->bti_nom->CurrentValue);

			// bti_des
			$beneficio_tipo->bti_des->EditCustomAttributes = "";
			$beneficio_tipo->bti_des->EditValue = ew_HtmlEncode($beneficio_tipo->bti_des->CurrentValue);

			// bti_obs
			$beneficio_tipo->bti_obs->EditCustomAttributes = "";
			$beneficio_tipo->bti_obs->EditValue = ew_HtmlEncode($beneficio_tipo->bti_obs->CurrentValue);

			// bti_uni_cod
			$beneficio_tipo->bti_uni_cod->EditCustomAttributes = "";
				$sFilterWrk = "";
			$sSqlWrk = "SELECT `uni_cod`, `uni_nom`, '' AS Disp2Fld, '' AS SelectFilterFld FROM `unidad`";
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
			$beneficio_tipo->bti_uni_cod->EditValue = $arwrk;

			// Edit refer script
			// bti_cod

			$beneficio_tipo->bti_cod->HrefValue = "";

			// bti_nom
			$beneficio_tipo->bti_nom->HrefValue = "";

			// bti_des
			$beneficio_tipo->bti_des->HrefValue = "";

			// bti_obs
			$beneficio_tipo->bti_obs->HrefValue = "";

			// bti_uni_cod
			$beneficio_tipo->bti_uni_cod->HrefValue = "";
		}

		// Call Row Rendered event
		if ($beneficio_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$beneficio_tipo->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $beneficio_tipo;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($beneficio_tipo->bti_nom->FormValue) && $beneficio_tipo->bti_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $beneficio_tipo->bti_nom->FldCaption();
		}
		if (!is_null($beneficio_tipo->bti_uni_cod->FormValue) && $beneficio_tipo->bti_uni_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $beneficio_tipo->bti_uni_cod->FldCaption();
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
		global $conn, $Security, $Language, $beneficio_tipo;
		$sFilter = $beneficio_tipo->KeyFilter();
		$beneficio_tipo->CurrentFilter = $sFilter;
		$sSql = $beneficio_tipo->SQL();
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

			// bti_nom
			$beneficio_tipo->bti_nom->SetDbValueDef($rsnew, $beneficio_tipo->bti_nom->CurrentValue, "", FALSE);

			// bti_des
			$beneficio_tipo->bti_des->SetDbValueDef($rsnew, $beneficio_tipo->bti_des->CurrentValue, NULL, FALSE);

			// bti_obs
			$beneficio_tipo->bti_obs->SetDbValueDef($rsnew, $beneficio_tipo->bti_obs->CurrentValue, NULL, FALSE);

			// bti_uni_cod
			$beneficio_tipo->bti_uni_cod->SetDbValueDef($rsnew, $beneficio_tipo->bti_uni_cod->CurrentValue, 0, FALSE);

			// Call Row Updating event
			$bUpdateRow = $beneficio_tipo->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($beneficio_tipo->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($beneficio_tipo->CancelMessage <> "") {
					$this->setMessage($beneficio_tipo->CancelMessage);
					$beneficio_tipo->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$beneficio_tipo->Row_Updated($rsold, $rsnew);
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
