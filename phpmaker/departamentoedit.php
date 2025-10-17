<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "departamentoinfo.php" ?>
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
$departamento_edit = new cdepartamento_edit();
$Page =& $departamento_edit;

// Page init
$departamento_edit->Page_Init();

// Page main
$departamento_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var departamento_edit = new ew_Page("departamento_edit");

// page properties
departamento_edit.PageID = "edit"; // page ID
departamento_edit.FormID = "fdepartamentoedit"; // form ID
var EW_PAGE_ID = departamento_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
departamento_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_dep_pai_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($departamento->dep_pai_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_dep_pob"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($departamento->dep_pob->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_dep_hom"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($departamento->dep_hom->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_dep_muj"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($departamento->dep_muj->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_dep_viv"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($departamento->dep_viv->FldErrMsg()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
departamento_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
departamento_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
departamento_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $departamento->TableCaption() ?><br><br>
<a href="<?php echo $departamento->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$departamento_edit->ShowMessage();
?>
<form name="fdepartamentoedit" id="fdepartamentoedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return departamento_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="departamento">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($departamento->dep_pai_cod->Visible) { // dep_pai_cod ?>
	<tr<?php echo $departamento->dep_pai_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_pai_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $departamento->dep_pai_cod->CellAttributes() ?>><span id="el_dep_pai_cod">
<select id="x_dep_pai_cod" name="x_dep_pai_cod" title="<?php echo $departamento->dep_pai_cod->FldTitle() ?>"<?php echo $departamento->dep_pai_cod->EditAttributes() ?>>
<?php
if (is_array($departamento->dep_pai_cod->EditValue)) {
	$arwrk = $departamento->dep_pai_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($departamento->dep_pai_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
</span><?php echo $departamento->dep_pai_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_cod->Visible) { // dep_cod ?>
	<tr<?php echo $departamento->dep_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_cod->FldCaption() ?></td>
		<td<?php echo $departamento->dep_cod->CellAttributes() ?>><span id="el_dep_cod">
<div<?php echo $departamento->dep_cod->ViewAttributes() ?>><?php echo $departamento->dep_cod->EditValue ?></div><input type="hidden" name="x_dep_cod" id="x_dep_cod" value="<?php echo ew_HtmlEncode($departamento->dep_cod->CurrentValue) ?>">
</span><?php echo $departamento->dep_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_nom->Visible) { // dep_nom ?>
	<tr<?php echo $departamento->dep_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_nom->FldCaption() ?></td>
		<td<?php echo $departamento->dep_nom->CellAttributes() ?>><span id="el_dep_nom">
<input type="text" name="x_dep_nom" id="x_dep_nom" title="<?php echo $departamento->dep_nom->FldTitle() ?>" size="30" maxlength="20" value="<?php echo $departamento->dep_nom->EditValue ?>"<?php echo $departamento->dep_nom->EditAttributes() ?>>
</span><?php echo $departamento->dep_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_abr->Visible) { // dep_abr ?>
	<tr<?php echo $departamento->dep_abr->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_abr->FldCaption() ?></td>
		<td<?php echo $departamento->dep_abr->CellAttributes() ?>><span id="el_dep_abr">
<input type="text" name="x_dep_abr" id="x_dep_abr" title="<?php echo $departamento->dep_abr->FldTitle() ?>" size="30" maxlength="3" value="<?php echo $departamento->dep_abr->EditValue ?>"<?php echo $departamento->dep_abr->EditAttributes() ?>>
</span><?php echo $departamento->dep_abr->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_pob->Visible) { // dep_pob ?>
	<tr<?php echo $departamento->dep_pob->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_pob->FldCaption() ?></td>
		<td<?php echo $departamento->dep_pob->CellAttributes() ?>><span id="el_dep_pob">
<input type="text" name="x_dep_pob" id="x_dep_pob" title="<?php echo $departamento->dep_pob->FldTitle() ?>" size="30" value="<?php echo $departamento->dep_pob->EditValue ?>"<?php echo $departamento->dep_pob->EditAttributes() ?>>
</span><?php echo $departamento->dep_pob->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_hom->Visible) { // dep_hom ?>
	<tr<?php echo $departamento->dep_hom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_hom->FldCaption() ?></td>
		<td<?php echo $departamento->dep_hom->CellAttributes() ?>><span id="el_dep_hom">
<input type="text" name="x_dep_hom" id="x_dep_hom" title="<?php echo $departamento->dep_hom->FldTitle() ?>" size="30" value="<?php echo $departamento->dep_hom->EditValue ?>"<?php echo $departamento->dep_hom->EditAttributes() ?>>
</span><?php echo $departamento->dep_hom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_muj->Visible) { // dep_muj ?>
	<tr<?php echo $departamento->dep_muj->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_muj->FldCaption() ?></td>
		<td<?php echo $departamento->dep_muj->CellAttributes() ?>><span id="el_dep_muj">
<input type="text" name="x_dep_muj" id="x_dep_muj" title="<?php echo $departamento->dep_muj->FldTitle() ?>" size="30" value="<?php echo $departamento->dep_muj->EditValue ?>"<?php echo $departamento->dep_muj->EditAttributes() ?>>
</span><?php echo $departamento->dep_muj->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_viv->Visible) { // dep_viv ?>
	<tr<?php echo $departamento->dep_viv->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_viv->FldCaption() ?></td>
		<td<?php echo $departamento->dep_viv->CellAttributes() ?>><span id="el_dep_viv">
<input type="text" name="x_dep_viv" id="x_dep_viv" title="<?php echo $departamento->dep_viv->FldTitle() ?>" size="30" value="<?php echo $departamento->dep_viv->EditValue ?>"<?php echo $departamento->dep_viv->EditAttributes() ?>>
</span><?php echo $departamento->dep_viv->CustomMsg ?></td>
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
$departamento_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class cdepartamento_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'departamento';

	// Page object name
	var $PageObjName = 'departamento_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $departamento;
		if ($departamento->UseTokenInUrl) $PageUrl .= "t=" . $departamento->TableVar . "&"; // Add page token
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
		global $objForm, $departamento;
		if ($departamento->UseTokenInUrl) {
			if ($objForm)
				return ($departamento->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($departamento->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cdepartamento_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (departamento)
		$GLOBALS["departamento"] = new cdepartamento();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'departamento', TRUE);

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
		global $departamento;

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
		global $objForm, $Language, $gsFormError, $departamento;

		// Load key from QueryString
		if (@$_GET["dep_cod"] <> "")
			$departamento->dep_cod->setQueryStringValue($_GET["dep_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$departamento->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$departamento->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$departamento->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$departamento->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($departamento->dep_cod->CurrentValue == "")
			$this->Page_Terminate("departamentolist.php"); // Invalid key, return to list
		switch ($departamento->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("departamentolist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$departamento->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $departamento->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$departamento->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$departamento->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $departamento;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $departamento;
		$departamento->dep_pai_cod->setFormValue($objForm->GetValue("x_dep_pai_cod"));
		$departamento->dep_cod->setFormValue($objForm->GetValue("x_dep_cod"));
		$departamento->dep_nom->setFormValue($objForm->GetValue("x_dep_nom"));
		$departamento->dep_abr->setFormValue($objForm->GetValue("x_dep_abr"));
		$departamento->dep_pob->setFormValue($objForm->GetValue("x_dep_pob"));
		$departamento->dep_hom->setFormValue($objForm->GetValue("x_dep_hom"));
		$departamento->dep_muj->setFormValue($objForm->GetValue("x_dep_muj"));
		$departamento->dep_viv->setFormValue($objForm->GetValue("x_dep_viv"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $departamento;
		$this->LoadRow();
		$departamento->dep_pai_cod->CurrentValue = $departamento->dep_pai_cod->FormValue;
		$departamento->dep_cod->CurrentValue = $departamento->dep_cod->FormValue;
		$departamento->dep_nom->CurrentValue = $departamento->dep_nom->FormValue;
		$departamento->dep_abr->CurrentValue = $departamento->dep_abr->FormValue;
		$departamento->dep_pob->CurrentValue = $departamento->dep_pob->FormValue;
		$departamento->dep_hom->CurrentValue = $departamento->dep_hom->FormValue;
		$departamento->dep_muj->CurrentValue = $departamento->dep_muj->FormValue;
		$departamento->dep_viv->CurrentValue = $departamento->dep_viv->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $departamento;
		$sFilter = $departamento->KeyFilter();

		// Call Row Selecting event
		$departamento->Row_Selecting($sFilter);

		// Load SQL based on filter
		$departamento->CurrentFilter = $sFilter;
		$sSql = $departamento->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$departamento->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $departamento;
		$departamento->dep_pai_cod->setDbValue($rs->fields('dep_pai_cod'));
		$departamento->dep_cod->setDbValue($rs->fields('dep_cod'));
		$departamento->dep_nom->setDbValue($rs->fields('dep_nom'));
		$departamento->dep_abr->setDbValue($rs->fields('dep_abr'));
		$departamento->dep_pob->setDbValue($rs->fields('dep_pob'));
		$departamento->dep_hom->setDbValue($rs->fields('dep_hom'));
		$departamento->dep_muj->setDbValue($rs->fields('dep_muj'));
		$departamento->dep_viv->setDbValue($rs->fields('dep_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $departamento;

		// Initialize URLs
		// Call Row_Rendering event

		$departamento->Row_Rendering();

		// Common render codes for all row types
		// dep_pai_cod

		$departamento->dep_pai_cod->CellCssStyle = ""; $departamento->dep_pai_cod->CellCssClass = "";
		$departamento->dep_pai_cod->CellAttrs = array(); $departamento->dep_pai_cod->ViewAttrs = array(); $departamento->dep_pai_cod->EditAttrs = array();

		// dep_cod
		$departamento->dep_cod->CellCssStyle = ""; $departamento->dep_cod->CellCssClass = "";
		$departamento->dep_cod->CellAttrs = array(); $departamento->dep_cod->ViewAttrs = array(); $departamento->dep_cod->EditAttrs = array();

		// dep_nom
		$departamento->dep_nom->CellCssStyle = ""; $departamento->dep_nom->CellCssClass = "";
		$departamento->dep_nom->CellAttrs = array(); $departamento->dep_nom->ViewAttrs = array(); $departamento->dep_nom->EditAttrs = array();

		// dep_abr
		$departamento->dep_abr->CellCssStyle = ""; $departamento->dep_abr->CellCssClass = "";
		$departamento->dep_abr->CellAttrs = array(); $departamento->dep_abr->ViewAttrs = array(); $departamento->dep_abr->EditAttrs = array();

		// dep_pob
		$departamento->dep_pob->CellCssStyle = ""; $departamento->dep_pob->CellCssClass = "";
		$departamento->dep_pob->CellAttrs = array(); $departamento->dep_pob->ViewAttrs = array(); $departamento->dep_pob->EditAttrs = array();

		// dep_hom
		$departamento->dep_hom->CellCssStyle = ""; $departamento->dep_hom->CellCssClass = "";
		$departamento->dep_hom->CellAttrs = array(); $departamento->dep_hom->ViewAttrs = array(); $departamento->dep_hom->EditAttrs = array();

		// dep_muj
		$departamento->dep_muj->CellCssStyle = ""; $departamento->dep_muj->CellCssClass = "";
		$departamento->dep_muj->CellAttrs = array(); $departamento->dep_muj->ViewAttrs = array(); $departamento->dep_muj->EditAttrs = array();

		// dep_viv
		$departamento->dep_viv->CellCssStyle = ""; $departamento->dep_viv->CellCssClass = "";
		$departamento->dep_viv->CellAttrs = array(); $departamento->dep_viv->ViewAttrs = array(); $departamento->dep_viv->EditAttrs = array();
		if ($departamento->RowType == EW_ROWTYPE_VIEW) { // View row

			// dep_pai_cod
			if (strval($departamento->dep_pai_cod->CurrentValue) <> "") {
				$sFilterWrk = "`pai_cod` = " . ew_AdjustSql($departamento->dep_pai_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `pai_nom` FROM `pais`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$departamento->dep_pai_cod->ViewValue = $rswrk->fields('pai_nom');
					$rswrk->Close();
				} else {
					$departamento->dep_pai_cod->ViewValue = $departamento->dep_pai_cod->CurrentValue;
				}
			} else {
				$departamento->dep_pai_cod->ViewValue = NULL;
			}
			$departamento->dep_pai_cod->CssStyle = "";
			$departamento->dep_pai_cod->CssClass = "";
			$departamento->dep_pai_cod->ViewCustomAttributes = "";

			// dep_cod
			$departamento->dep_cod->ViewValue = $departamento->dep_cod->CurrentValue;
			$departamento->dep_cod->CssStyle = "";
			$departamento->dep_cod->CssClass = "";
			$departamento->dep_cod->ViewCustomAttributes = "";

			// dep_nom
			$departamento->dep_nom->ViewValue = $departamento->dep_nom->CurrentValue;
			$departamento->dep_nom->CssStyle = "";
			$departamento->dep_nom->CssClass = "";
			$departamento->dep_nom->ViewCustomAttributes = "";

			// dep_abr
			$departamento->dep_abr->ViewValue = $departamento->dep_abr->CurrentValue;
			$departamento->dep_abr->CssStyle = "";
			$departamento->dep_abr->CssClass = "";
			$departamento->dep_abr->ViewCustomAttributes = "";

			// dep_pob
			$departamento->dep_pob->ViewValue = $departamento->dep_pob->CurrentValue;
			$departamento->dep_pob->CssStyle = "";
			$departamento->dep_pob->CssClass = "";
			$departamento->dep_pob->ViewCustomAttributes = "";

			// dep_hom
			$departamento->dep_hom->ViewValue = $departamento->dep_hom->CurrentValue;
			$departamento->dep_hom->CssStyle = "";
			$departamento->dep_hom->CssClass = "";
			$departamento->dep_hom->ViewCustomAttributes = "";

			// dep_muj
			$departamento->dep_muj->ViewValue = $departamento->dep_muj->CurrentValue;
			$departamento->dep_muj->CssStyle = "";
			$departamento->dep_muj->CssClass = "";
			$departamento->dep_muj->ViewCustomAttributes = "";

			// dep_viv
			$departamento->dep_viv->ViewValue = $departamento->dep_viv->CurrentValue;
			$departamento->dep_viv->CssStyle = "";
			$departamento->dep_viv->CssClass = "";
			$departamento->dep_viv->ViewCustomAttributes = "";

			// dep_pai_cod
			$departamento->dep_pai_cod->HrefValue = "";
			$departamento->dep_pai_cod->TooltipValue = "";

			// dep_cod
			$departamento->dep_cod->HrefValue = "";
			$departamento->dep_cod->TooltipValue = "";

			// dep_nom
			$departamento->dep_nom->HrefValue = "";
			$departamento->dep_nom->TooltipValue = "";

			// dep_abr
			$departamento->dep_abr->HrefValue = "";
			$departamento->dep_abr->TooltipValue = "";

			// dep_pob
			$departamento->dep_pob->HrefValue = "";
			$departamento->dep_pob->TooltipValue = "";

			// dep_hom
			$departamento->dep_hom->HrefValue = "";
			$departamento->dep_hom->TooltipValue = "";

			// dep_muj
			$departamento->dep_muj->HrefValue = "";
			$departamento->dep_muj->TooltipValue = "";

			// dep_viv
			$departamento->dep_viv->HrefValue = "";
			$departamento->dep_viv->TooltipValue = "";
		} elseif ($departamento->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// dep_pai_cod
			$departamento->dep_pai_cod->EditCustomAttributes = "";
				$sFilterWrk = "";
			$sSqlWrk = "SELECT `pai_cod`, `pai_nom`, '' AS Disp2Fld, '' AS SelectFilterFld FROM `pais`";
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
			$departamento->dep_pai_cod->EditValue = $arwrk;

			// dep_cod
			$departamento->dep_cod->EditCustomAttributes = "";
			$departamento->dep_cod->EditValue = $departamento->dep_cod->CurrentValue;
			$departamento->dep_cod->CssStyle = "";
			$departamento->dep_cod->CssClass = "";
			$departamento->dep_cod->ViewCustomAttributes = "";

			// dep_nom
			$departamento->dep_nom->EditCustomAttributes = "";
			$departamento->dep_nom->EditValue = ew_HtmlEncode($departamento->dep_nom->CurrentValue);

			// dep_abr
			$departamento->dep_abr->EditCustomAttributes = "";
			$departamento->dep_abr->EditValue = ew_HtmlEncode($departamento->dep_abr->CurrentValue);

			// dep_pob
			$departamento->dep_pob->EditCustomAttributes = "";
			$departamento->dep_pob->EditValue = ew_HtmlEncode($departamento->dep_pob->CurrentValue);

			// dep_hom
			$departamento->dep_hom->EditCustomAttributes = "";
			$departamento->dep_hom->EditValue = ew_HtmlEncode($departamento->dep_hom->CurrentValue);

			// dep_muj
			$departamento->dep_muj->EditCustomAttributes = "";
			$departamento->dep_muj->EditValue = ew_HtmlEncode($departamento->dep_muj->CurrentValue);

			// dep_viv
			$departamento->dep_viv->EditCustomAttributes = "";
			$departamento->dep_viv->EditValue = ew_HtmlEncode($departamento->dep_viv->CurrentValue);

			// Edit refer script
			// dep_pai_cod

			$departamento->dep_pai_cod->HrefValue = "";

			// dep_cod
			$departamento->dep_cod->HrefValue = "";

			// dep_nom
			$departamento->dep_nom->HrefValue = "";

			// dep_abr
			$departamento->dep_abr->HrefValue = "";

			// dep_pob
			$departamento->dep_pob->HrefValue = "";

			// dep_hom
			$departamento->dep_hom->HrefValue = "";

			// dep_muj
			$departamento->dep_muj->HrefValue = "";

			// dep_viv
			$departamento->dep_viv->HrefValue = "";
		}

		// Call Row Rendered event
		if ($departamento->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$departamento->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $departamento;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($departamento->dep_pai_cod->FormValue) && $departamento->dep_pai_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $departamento->dep_pai_cod->FldCaption();
		}
		if (!ew_CheckInteger($departamento->dep_pob->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $departamento->dep_pob->FldErrMsg();
		}
		if (!ew_CheckInteger($departamento->dep_hom->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $departamento->dep_hom->FldErrMsg();
		}
		if (!ew_CheckInteger($departamento->dep_muj->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $departamento->dep_muj->FldErrMsg();
		}
		if (!ew_CheckInteger($departamento->dep_viv->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $departamento->dep_viv->FldErrMsg();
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
		global $conn, $Security, $Language, $departamento;
		$sFilter = $departamento->KeyFilter();
		$departamento->CurrentFilter = $sFilter;
		$sSql = $departamento->SQL();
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

			// dep_pai_cod
			$departamento->dep_pai_cod->SetDbValueDef($rsnew, $departamento->dep_pai_cod->CurrentValue, 0, FALSE);

			// dep_nom
			$departamento->dep_nom->SetDbValueDef($rsnew, $departamento->dep_nom->CurrentValue, NULL, FALSE);

			// dep_abr
			$departamento->dep_abr->SetDbValueDef($rsnew, $departamento->dep_abr->CurrentValue, NULL, FALSE);

			// dep_pob
			$departamento->dep_pob->SetDbValueDef($rsnew, $departamento->dep_pob->CurrentValue, NULL, FALSE);

			// dep_hom
			$departamento->dep_hom->SetDbValueDef($rsnew, $departamento->dep_hom->CurrentValue, NULL, FALSE);

			// dep_muj
			$departamento->dep_muj->SetDbValueDef($rsnew, $departamento->dep_muj->CurrentValue, NULL, FALSE);

			// dep_viv
			$departamento->dep_viv->SetDbValueDef($rsnew, $departamento->dep_viv->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $departamento->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($departamento->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($departamento->CancelMessage <> "") {
					$this->setMessage($departamento->CancelMessage);
					$departamento->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$departamento->Row_Updated($rsold, $rsnew);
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
