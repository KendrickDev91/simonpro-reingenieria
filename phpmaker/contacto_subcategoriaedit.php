<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "contacto_subcategoriainfo.php" ?>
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
$contacto_subcategoria_edit = new ccontacto_subcategoria_edit();
$Page =& $contacto_subcategoria_edit;

// Page init
$contacto_subcategoria_edit->Page_Init();

// Page main
$contacto_subcategoria_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var contacto_subcategoria_edit = new ew_Page("contacto_subcategoria_edit");

// page properties
contacto_subcategoria_edit.PageID = "edit"; // page ID
contacto_subcategoria_edit.FormID = "fcontacto_subcategoriaedit"; // form ID
var EW_PAGE_ID = contacto_subcategoria_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
contacto_subcategoria_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_csc_cca_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($contacto_subcategoria->csc_cca_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_csc_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($contacto_subcategoria->csc_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
contacto_subcategoria_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
contacto_subcategoria_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
contacto_subcategoria_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $contacto_subcategoria->TableCaption() ?><br><br>
<a href="<?php echo $contacto_subcategoria->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$contacto_subcategoria_edit->ShowMessage();
?>
<form name="fcontacto_subcategoriaedit" id="fcontacto_subcategoriaedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return contacto_subcategoria_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="contacto_subcategoria">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($contacto_subcategoria->csc_cca_cod->Visible) { // csc_cca_cod ?>
	<tr<?php echo $contacto_subcategoria->csc_cca_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subcategoria->csc_cca_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $contacto_subcategoria->csc_cca_cod->CellAttributes() ?>><span id="el_csc_cca_cod">
<select id="x_csc_cca_cod" name="x_csc_cca_cod" title="<?php echo $contacto_subcategoria->csc_cca_cod->FldTitle() ?>"<?php echo $contacto_subcategoria->csc_cca_cod->EditAttributes() ?>>
<?php
if (is_array($contacto_subcategoria->csc_cca_cod->EditValue)) {
	$arwrk = $contacto_subcategoria->csc_cca_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($contacto_subcategoria->csc_cca_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
</span><?php echo $contacto_subcategoria->csc_cca_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($contacto_subcategoria->csc_cod->Visible) { // csc_cod ?>
	<tr<?php echo $contacto_subcategoria->csc_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subcategoria->csc_cod->FldCaption() ?></td>
		<td<?php echo $contacto_subcategoria->csc_cod->CellAttributes() ?>><span id="el_csc_cod">
<div<?php echo $contacto_subcategoria->csc_cod->ViewAttributes() ?>><?php echo $contacto_subcategoria->csc_cod->EditValue ?></div><input type="hidden" name="x_csc_cod" id="x_csc_cod" value="<?php echo ew_HtmlEncode($contacto_subcategoria->csc_cod->CurrentValue) ?>">
</span><?php echo $contacto_subcategoria->csc_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($contacto_subcategoria->csc_nom->Visible) { // csc_nom ?>
	<tr<?php echo $contacto_subcategoria->csc_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subcategoria->csc_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $contacto_subcategoria->csc_nom->CellAttributes() ?>><span id="el_csc_nom">
<input type="text" name="x_csc_nom" id="x_csc_nom" title="<?php echo $contacto_subcategoria->csc_nom->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $contacto_subcategoria->csc_nom->EditValue ?>"<?php echo $contacto_subcategoria->csc_nom->EditAttributes() ?>>
</span><?php echo $contacto_subcategoria->csc_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($contacto_subcategoria->csc_des->Visible) { // csc_des ?>
	<tr<?php echo $contacto_subcategoria->csc_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subcategoria->csc_des->FldCaption() ?></td>
		<td<?php echo $contacto_subcategoria->csc_des->CellAttributes() ?>><span id="el_csc_des">
<input type="text" name="x_csc_des" id="x_csc_des" title="<?php echo $contacto_subcategoria->csc_des->FldTitle() ?>" size="30" maxlength="250" value="<?php echo $contacto_subcategoria->csc_des->EditValue ?>"<?php echo $contacto_subcategoria->csc_des->EditAttributes() ?>>
</span><?php echo $contacto_subcategoria->csc_des->CustomMsg ?></td>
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
$contacto_subcategoria_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class ccontacto_subcategoria_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'contacto_subcategoria';

	// Page object name
	var $PageObjName = 'contacto_subcategoria_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $contacto_subcategoria;
		if ($contacto_subcategoria->UseTokenInUrl) $PageUrl .= "t=" . $contacto_subcategoria->TableVar . "&"; // Add page token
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
		global $objForm, $contacto_subcategoria;
		if ($contacto_subcategoria->UseTokenInUrl) {
			if ($objForm)
				return ($contacto_subcategoria->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($contacto_subcategoria->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccontacto_subcategoria_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (contacto_subcategoria)
		$GLOBALS["contacto_subcategoria"] = new ccontacto_subcategoria();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'contacto_subcategoria', TRUE);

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
		global $contacto_subcategoria;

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
		global $objForm, $Language, $gsFormError, $contacto_subcategoria;

		// Load key from QueryString
		if (@$_GET["csc_cod"] <> "")
			$contacto_subcategoria->csc_cod->setQueryStringValue($_GET["csc_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$contacto_subcategoria->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$contacto_subcategoria->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$contacto_subcategoria->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$contacto_subcategoria->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($contacto_subcategoria->csc_cod->CurrentValue == "")
			$this->Page_Terminate("contacto_subcategorialist.php"); // Invalid key, return to list
		switch ($contacto_subcategoria->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("contacto_subcategorialist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$contacto_subcategoria->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $contacto_subcategoria->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$contacto_subcategoria->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$contacto_subcategoria->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $contacto_subcategoria;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $contacto_subcategoria;
		$contacto_subcategoria->csc_cca_cod->setFormValue($objForm->GetValue("x_csc_cca_cod"));
		$contacto_subcategoria->csc_cod->setFormValue($objForm->GetValue("x_csc_cod"));
		$contacto_subcategoria->csc_nom->setFormValue($objForm->GetValue("x_csc_nom"));
		$contacto_subcategoria->csc_des->setFormValue($objForm->GetValue("x_csc_des"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $contacto_subcategoria;
		$this->LoadRow();
		$contacto_subcategoria->csc_cca_cod->CurrentValue = $contacto_subcategoria->csc_cca_cod->FormValue;
		$contacto_subcategoria->csc_cod->CurrentValue = $contacto_subcategoria->csc_cod->FormValue;
		$contacto_subcategoria->csc_nom->CurrentValue = $contacto_subcategoria->csc_nom->FormValue;
		$contacto_subcategoria->csc_des->CurrentValue = $contacto_subcategoria->csc_des->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $contacto_subcategoria;
		$sFilter = $contacto_subcategoria->KeyFilter();

		// Call Row Selecting event
		$contacto_subcategoria->Row_Selecting($sFilter);

		// Load SQL based on filter
		$contacto_subcategoria->CurrentFilter = $sFilter;
		$sSql = $contacto_subcategoria->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$contacto_subcategoria->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $contacto_subcategoria;
		$contacto_subcategoria->csc_cca_cod->setDbValue($rs->fields('csc_cca_cod'));
		$contacto_subcategoria->csc_cod->setDbValue($rs->fields('csc_cod'));
		$contacto_subcategoria->csc_nom->setDbValue($rs->fields('csc_nom'));
		$contacto_subcategoria->csc_des->setDbValue($rs->fields('csc_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $contacto_subcategoria;

		// Initialize URLs
		// Call Row_Rendering event

		$contacto_subcategoria->Row_Rendering();

		// Common render codes for all row types
		// csc_cca_cod

		$contacto_subcategoria->csc_cca_cod->CellCssStyle = ""; $contacto_subcategoria->csc_cca_cod->CellCssClass = "";
		$contacto_subcategoria->csc_cca_cod->CellAttrs = array(); $contacto_subcategoria->csc_cca_cod->ViewAttrs = array(); $contacto_subcategoria->csc_cca_cod->EditAttrs = array();

		// csc_cod
		$contacto_subcategoria->csc_cod->CellCssStyle = ""; $contacto_subcategoria->csc_cod->CellCssClass = "";
		$contacto_subcategoria->csc_cod->CellAttrs = array(); $contacto_subcategoria->csc_cod->ViewAttrs = array(); $contacto_subcategoria->csc_cod->EditAttrs = array();

		// csc_nom
		$contacto_subcategoria->csc_nom->CellCssStyle = ""; $contacto_subcategoria->csc_nom->CellCssClass = "";
		$contacto_subcategoria->csc_nom->CellAttrs = array(); $contacto_subcategoria->csc_nom->ViewAttrs = array(); $contacto_subcategoria->csc_nom->EditAttrs = array();

		// csc_des
		$contacto_subcategoria->csc_des->CellCssStyle = ""; $contacto_subcategoria->csc_des->CellCssClass = "";
		$contacto_subcategoria->csc_des->CellAttrs = array(); $contacto_subcategoria->csc_des->ViewAttrs = array(); $contacto_subcategoria->csc_des->EditAttrs = array();
		if ($contacto_subcategoria->RowType == EW_ROWTYPE_VIEW) { // View row

			// csc_cca_cod
			if (strval($contacto_subcategoria->csc_cca_cod->CurrentValue) <> "") {
				$sFilterWrk = "`cca_cod` = " . ew_AdjustSql($contacto_subcategoria->csc_cca_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `cca_nom` FROM `contacto_categoria`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$contacto_subcategoria->csc_cca_cod->ViewValue = $rswrk->fields('cca_nom');
					$rswrk->Close();
				} else {
					$contacto_subcategoria->csc_cca_cod->ViewValue = $contacto_subcategoria->csc_cca_cod->CurrentValue;
				}
			} else {
				$contacto_subcategoria->csc_cca_cod->ViewValue = NULL;
			}
			$contacto_subcategoria->csc_cca_cod->CssStyle = "";
			$contacto_subcategoria->csc_cca_cod->CssClass = "";
			$contacto_subcategoria->csc_cca_cod->ViewCustomAttributes = "";

			// csc_cod
			$contacto_subcategoria->csc_cod->ViewValue = $contacto_subcategoria->csc_cod->CurrentValue;
			$contacto_subcategoria->csc_cod->CssStyle = "";
			$contacto_subcategoria->csc_cod->CssClass = "";
			$contacto_subcategoria->csc_cod->ViewCustomAttributes = "";

			// csc_nom
			$contacto_subcategoria->csc_nom->ViewValue = $contacto_subcategoria->csc_nom->CurrentValue;
			$contacto_subcategoria->csc_nom->CssStyle = "";
			$contacto_subcategoria->csc_nom->CssClass = "";
			$contacto_subcategoria->csc_nom->ViewCustomAttributes = "";

			// csc_des
			$contacto_subcategoria->csc_des->ViewValue = $contacto_subcategoria->csc_des->CurrentValue;
			$contacto_subcategoria->csc_des->CssStyle = "";
			$contacto_subcategoria->csc_des->CssClass = "";
			$contacto_subcategoria->csc_des->ViewCustomAttributes = "";

			// csc_cca_cod
			$contacto_subcategoria->csc_cca_cod->HrefValue = "";
			$contacto_subcategoria->csc_cca_cod->TooltipValue = "";

			// csc_cod
			$contacto_subcategoria->csc_cod->HrefValue = "";
			$contacto_subcategoria->csc_cod->TooltipValue = "";

			// csc_nom
			$contacto_subcategoria->csc_nom->HrefValue = "";
			$contacto_subcategoria->csc_nom->TooltipValue = "";

			// csc_des
			$contacto_subcategoria->csc_des->HrefValue = "";
			$contacto_subcategoria->csc_des->TooltipValue = "";
		} elseif ($contacto_subcategoria->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// csc_cca_cod
			$contacto_subcategoria->csc_cca_cod->EditCustomAttributes = "";
				$sFilterWrk = "";
			$sSqlWrk = "SELECT `cca_cod`, `cca_nom`, '' AS Disp2Fld, '' AS SelectFilterFld FROM `contacto_categoria`";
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
			$contacto_subcategoria->csc_cca_cod->EditValue = $arwrk;

			// csc_cod
			$contacto_subcategoria->csc_cod->EditCustomAttributes = "";
			$contacto_subcategoria->csc_cod->EditValue = $contacto_subcategoria->csc_cod->CurrentValue;
			$contacto_subcategoria->csc_cod->CssStyle = "";
			$contacto_subcategoria->csc_cod->CssClass = "";
			$contacto_subcategoria->csc_cod->ViewCustomAttributes = "";

			// csc_nom
			$contacto_subcategoria->csc_nom->EditCustomAttributes = "";
			$contacto_subcategoria->csc_nom->EditValue = ew_HtmlEncode($contacto_subcategoria->csc_nom->CurrentValue);

			// csc_des
			$contacto_subcategoria->csc_des->EditCustomAttributes = "";
			$contacto_subcategoria->csc_des->EditValue = ew_HtmlEncode($contacto_subcategoria->csc_des->CurrentValue);

			// Edit refer script
			// csc_cca_cod

			$contacto_subcategoria->csc_cca_cod->HrefValue = "";

			// csc_cod
			$contacto_subcategoria->csc_cod->HrefValue = "";

			// csc_nom
			$contacto_subcategoria->csc_nom->HrefValue = "";

			// csc_des
			$contacto_subcategoria->csc_des->HrefValue = "";
		}

		// Call Row Rendered event
		if ($contacto_subcategoria->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$contacto_subcategoria->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $contacto_subcategoria;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($contacto_subcategoria->csc_cca_cod->FormValue) && $contacto_subcategoria->csc_cca_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $contacto_subcategoria->csc_cca_cod->FldCaption();
		}
		if (!is_null($contacto_subcategoria->csc_nom->FormValue) && $contacto_subcategoria->csc_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $contacto_subcategoria->csc_nom->FldCaption();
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
		global $conn, $Security, $Language, $contacto_subcategoria;
		$sFilter = $contacto_subcategoria->KeyFilter();
		$contacto_subcategoria->CurrentFilter = $sFilter;
		$sSql = $contacto_subcategoria->SQL();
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

			// csc_cca_cod
			$contacto_subcategoria->csc_cca_cod->SetDbValueDef($rsnew, $contacto_subcategoria->csc_cca_cod->CurrentValue, 0, FALSE);

			// csc_nom
			$contacto_subcategoria->csc_nom->SetDbValueDef($rsnew, $contacto_subcategoria->csc_nom->CurrentValue, "", FALSE);

			// csc_des
			$contacto_subcategoria->csc_des->SetDbValueDef($rsnew, $contacto_subcategoria->csc_des->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $contacto_subcategoria->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($contacto_subcategoria->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($contacto_subcategoria->CancelMessage <> "") {
					$this->setMessage($contacto_subcategoria->CancelMessage);
					$contacto_subcategoria->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$contacto_subcategoria->Row_Updated($rsold, $rsnew);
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
