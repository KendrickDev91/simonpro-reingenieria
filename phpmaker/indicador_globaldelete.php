<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "indicador_globalinfo.php" ?>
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
$indicador_global_delete = new cindicador_global_delete();
$Page =& $indicador_global_delete;

// Page init
$indicador_global_delete->Page_Init();

// Page main
$indicador_global_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var indicador_global_delete = new ew_Page("indicador_global_delete");

// page properties
indicador_global_delete.PageID = "delete"; // page ID
indicador_global_delete.FormID = "findicador_globaldelete"; // form ID
var EW_PAGE_ID = indicador_global_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
indicador_global_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
indicador_global_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
indicador_global_delete.ValidateRequired = false; // no JavaScript validation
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
<?php

// Load records for display
if ($rs = $indicador_global_delete->LoadRecordset())
	$indicador_global_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($indicador_global_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$indicador_global_delete->Page_Terminate("indicador_globallist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $indicador_global->TableCaption() ?><br><br>
<a href="<?php echo $indicador_global->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$indicador_global_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="indicador_global">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($indicador_global_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $indicador_global->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $indicador_global->igl_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $indicador_global->igl_uni_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $indicador_global->igl_nom->FldCaption() ?></td>
		<td valign="top"><?php echo $indicador_global->igl_des->FldCaption() ?></td>
		<td valign="top"><?php echo $indicador_global->igl_def->FldCaption() ?></td>
		<td valign="top"><?php echo $indicador_global->igl_mca->FldCaption() ?></td>
		<td valign="top"><?php echo $indicador_global->igl_mve->FldCaption() ?></td>
		<td valign="top"><?php echo $indicador_global->igl_fue->FldCaption() ?></td>
		<td valign="top"><?php echo $indicador_global->igl_tip->FldCaption() ?></td>
		<td valign="top"><?php echo $indicador_global->igl_cal->FldCaption() ?></td>
		<td valign="top"><?php echo $indicador_global->igl_ord->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$indicador_global_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$indicador_global_delete->lRecCnt++;

	// Set row properties
	$indicador_global->CssClass = "";
	$indicador_global->CssStyle = "";
	$indicador_global->RowAttrs = array();
	$indicador_global->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$indicador_global_delete->LoadRowValues($rs);

	// Render row
	$indicador_global_delete->RenderRow();
?>
	<tr<?php echo $indicador_global->RowAttributes() ?>>
		<td<?php echo $indicador_global->igl_cod->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_cod->ViewAttributes() ?>><?php echo $indicador_global->igl_cod->ListViewValue() ?></div></td>
		<td<?php echo $indicador_global->igl_uni_cod->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_uni_cod->ViewAttributes() ?>><?php echo $indicador_global->igl_uni_cod->ListViewValue() ?></div></td>
		<td<?php echo $indicador_global->igl_nom->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_nom->ViewAttributes() ?>><?php echo $indicador_global->igl_nom->ListViewValue() ?></div></td>
		<td<?php echo $indicador_global->igl_des->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_des->ViewAttributes() ?>><?php echo $indicador_global->igl_des->ListViewValue() ?></div></td>
		<td<?php echo $indicador_global->igl_def->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_def->ViewAttributes() ?>><?php echo $indicador_global->igl_def->ListViewValue() ?></div></td>
		<td<?php echo $indicador_global->igl_mca->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_mca->ViewAttributes() ?>><?php echo $indicador_global->igl_mca->ListViewValue() ?></div></td>
		<td<?php echo $indicador_global->igl_mve->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_mve->ViewAttributes() ?>><?php echo $indicador_global->igl_mve->ListViewValue() ?></div></td>
		<td<?php echo $indicador_global->igl_fue->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_fue->ViewAttributes() ?>><?php echo $indicador_global->igl_fue->ListViewValue() ?></div></td>
		<td<?php echo $indicador_global->igl_tip->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_tip->ViewAttributes() ?>><?php echo $indicador_global->igl_tip->ListViewValue() ?></div></td>
		<td<?php echo $indicador_global->igl_cal->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_cal->ViewAttributes() ?>><?php echo $indicador_global->igl_cal->ListViewValue() ?></div></td>
		<td<?php echo $indicador_global->igl_ord->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_ord->ViewAttributes() ?>><?php echo $indicador_global->igl_ord->ListViewValue() ?></div></td>
	</tr>
<?php
	$rs->MoveNext();
}
$rs->Close();
?>
</tbody>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="Action" id="Action" value="<?php echo ew_BtnCaption($Language->Phrase("DeleteBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$indicador_global_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class cindicador_global_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'indicador_global';

	// Page object name
	var $PageObjName = 'indicador_global_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $indicador_global;
		if ($indicador_global->UseTokenInUrl) $PageUrl .= "t=" . $indicador_global->TableVar . "&"; // Add page token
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
		global $objForm, $indicador_global;
		if ($indicador_global->UseTokenInUrl) {
			if ($objForm)
				return ($indicador_global->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($indicador_global->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cindicador_global_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (indicador_global)
		$GLOBALS["indicador_global"] = new cindicador_global();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'indicador_global', TRUE);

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
		global $indicador_global;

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
	var $lTotalRecs = 0;
	var $lRecCnt;
	var $arRecKeys = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $indicador_global;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["igl_cod"] <> "") {
			$indicador_global->igl_cod->setQueryStringValue($_GET["igl_cod"]);
			if (!is_numeric($indicador_global->igl_cod->QueryStringValue))
				$this->Page_Terminate("indicador_globallist.php"); // Prevent SQL injection, exit
			$sKey .= $indicador_global->igl_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if ($bSingleDelete) {
			$nKeySelected = 1; // Set up key selected count
			$this->arRecKeys[0] = $sKey;
		} else {
			if (isset($_POST["key_m"])) { // Key in form
				$nKeySelected = count($_POST["key_m"]); // Set up key selected count
				$this->arRecKeys = ew_StripSlashes($_POST["key_m"]);
			}
		}
		if ($nKeySelected <= 0)
			$this->Page_Terminate("indicador_globallist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("indicador_globallist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`igl_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in indicador_global class, indicador_globalinfo.php

		$indicador_global->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$indicador_global->CurrentAction = $_POST["a_delete"];
		} else {
			$indicador_global->CurrentAction = "I"; // Display record
		}
		switch ($indicador_global->CurrentAction) {
			case "D": // Delete
				$indicador_global->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($indicador_global->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $indicador_global;
		$DeleteRows = TRUE;
		$sWrkFilter = $indicador_global->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in indicador_global class, indicador_globalinfo.php

		$indicador_global->CurrentFilter = $sWrkFilter;
		$sSql = $indicador_global->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE) {
			return FALSE;
		} elseif ($rs->EOF) {
			$this->setMessage($Language->Phrase("NoRecord")); // No record found
			$rs->Close();
			return FALSE;
		}
		$conn->BeginTrans();

		// Clone old rows
		$rsold = ($rs) ? $rs->GetRows() : array();
		if ($rs)
			$rs->Close();

		// Call row deleting event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$DeleteRows = $indicador_global->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['igl_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($indicador_global->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($indicador_global->CancelMessage <> "") {
				$this->setMessage($indicador_global->CancelMessage);
				$indicador_global->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("DeleteCancelled"));
			}
		}
		if ($DeleteRows) {
			$conn->CommitTrans(); // Commit the changes
		} else {
			$conn->RollbackTrans(); // Rollback changes
		}

		// Call Row Deleted event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$indicador_global->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $indicador_global;

		// Call Recordset Selecting event
		$indicador_global->Recordset_Selecting($indicador_global->CurrentFilter);

		// Load List page SQL
		$sSql = $indicador_global->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$indicador_global->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $indicador_global;
		$sFilter = $indicador_global->KeyFilter();

		// Call Row Selecting event
		$indicador_global->Row_Selecting($sFilter);

		// Load SQL based on filter
		$indicador_global->CurrentFilter = $sFilter;
		$sSql = $indicador_global->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$indicador_global->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $indicador_global;
		$indicador_global->igl_cod->setDbValue($rs->fields('igl_cod'));
		$indicador_global->igl_uni_cod->setDbValue($rs->fields('igl_uni_cod'));
		$indicador_global->igl_nom->setDbValue($rs->fields('igl_nom'));
		$indicador_global->igl_des->setDbValue($rs->fields('igl_des'));
		$indicador_global->igl_def->setDbValue($rs->fields('igl_def'));
		$indicador_global->igl_mca->setDbValue($rs->fields('igl_mca'));
		$indicador_global->igl_mve->setDbValue($rs->fields('igl_mve'));
		$indicador_global->igl_fue->setDbValue($rs->fields('igl_fue'));
		$indicador_global->igl_tip->setDbValue($rs->fields('igl_tip'));
		$indicador_global->igl_cal->setDbValue($rs->fields('igl_cal'));
		$indicador_global->igl_ord->setDbValue($rs->fields('igl_ord'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $indicador_global;

		// Initialize URLs
		// Call Row_Rendering event

		$indicador_global->Row_Rendering();

		// Common render codes for all row types
		// igl_cod

		$indicador_global->igl_cod->CellCssStyle = ""; $indicador_global->igl_cod->CellCssClass = "";
		$indicador_global->igl_cod->CellAttrs = array(); $indicador_global->igl_cod->ViewAttrs = array(); $indicador_global->igl_cod->EditAttrs = array();

		// igl_uni_cod
		$indicador_global->igl_uni_cod->CellCssStyle = ""; $indicador_global->igl_uni_cod->CellCssClass = "";
		$indicador_global->igl_uni_cod->CellAttrs = array(); $indicador_global->igl_uni_cod->ViewAttrs = array(); $indicador_global->igl_uni_cod->EditAttrs = array();

		// igl_nom
		$indicador_global->igl_nom->CellCssStyle = ""; $indicador_global->igl_nom->CellCssClass = "";
		$indicador_global->igl_nom->CellAttrs = array(); $indicador_global->igl_nom->ViewAttrs = array(); $indicador_global->igl_nom->EditAttrs = array();

		// igl_des
		$indicador_global->igl_des->CellCssStyle = ""; $indicador_global->igl_des->CellCssClass = "";
		$indicador_global->igl_des->CellAttrs = array(); $indicador_global->igl_des->ViewAttrs = array(); $indicador_global->igl_des->EditAttrs = array();

		// igl_def
		$indicador_global->igl_def->CellCssStyle = ""; $indicador_global->igl_def->CellCssClass = "";
		$indicador_global->igl_def->CellAttrs = array(); $indicador_global->igl_def->ViewAttrs = array(); $indicador_global->igl_def->EditAttrs = array();

		// igl_mca
		$indicador_global->igl_mca->CellCssStyle = ""; $indicador_global->igl_mca->CellCssClass = "";
		$indicador_global->igl_mca->CellAttrs = array(); $indicador_global->igl_mca->ViewAttrs = array(); $indicador_global->igl_mca->EditAttrs = array();

		// igl_mve
		$indicador_global->igl_mve->CellCssStyle = ""; $indicador_global->igl_mve->CellCssClass = "";
		$indicador_global->igl_mve->CellAttrs = array(); $indicador_global->igl_mve->ViewAttrs = array(); $indicador_global->igl_mve->EditAttrs = array();

		// igl_fue
		$indicador_global->igl_fue->CellCssStyle = ""; $indicador_global->igl_fue->CellCssClass = "";
		$indicador_global->igl_fue->CellAttrs = array(); $indicador_global->igl_fue->ViewAttrs = array(); $indicador_global->igl_fue->EditAttrs = array();

		// igl_tip
		$indicador_global->igl_tip->CellCssStyle = ""; $indicador_global->igl_tip->CellCssClass = "";
		$indicador_global->igl_tip->CellAttrs = array(); $indicador_global->igl_tip->ViewAttrs = array(); $indicador_global->igl_tip->EditAttrs = array();

		// igl_cal
		$indicador_global->igl_cal->CellCssStyle = ""; $indicador_global->igl_cal->CellCssClass = "";
		$indicador_global->igl_cal->CellAttrs = array(); $indicador_global->igl_cal->ViewAttrs = array(); $indicador_global->igl_cal->EditAttrs = array();

		// igl_ord
		$indicador_global->igl_ord->CellCssStyle = ""; $indicador_global->igl_ord->CellCssClass = "";
		$indicador_global->igl_ord->CellAttrs = array(); $indicador_global->igl_ord->ViewAttrs = array(); $indicador_global->igl_ord->EditAttrs = array();
		if ($indicador_global->RowType == EW_ROWTYPE_VIEW) { // View row

			// igl_cod
			$indicador_global->igl_cod->ViewValue = $indicador_global->igl_cod->CurrentValue;
			$indicador_global->igl_cod->CssStyle = "";
			$indicador_global->igl_cod->CssClass = "";
			$indicador_global->igl_cod->ViewCustomAttributes = "";

			// igl_uni_cod
			if (strval($indicador_global->igl_uni_cod->CurrentValue) <> "") {
				$sFilterWrk = "`uni_cod` = " . ew_AdjustSql($indicador_global->igl_uni_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `uni_nom` FROM `unidad`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$indicador_global->igl_uni_cod->ViewValue = $rswrk->fields('uni_nom');
					$rswrk->Close();
				} else {
					$indicador_global->igl_uni_cod->ViewValue = $indicador_global->igl_uni_cod->CurrentValue;
				}
			} else {
				$indicador_global->igl_uni_cod->ViewValue = NULL;
			}
			$indicador_global->igl_uni_cod->CssStyle = "";
			$indicador_global->igl_uni_cod->CssClass = "";
			$indicador_global->igl_uni_cod->ViewCustomAttributes = "";

			// igl_nom
			$indicador_global->igl_nom->ViewValue = $indicador_global->igl_nom->CurrentValue;
			$indicador_global->igl_nom->CssStyle = "";
			$indicador_global->igl_nom->CssClass = "";
			$indicador_global->igl_nom->ViewCustomAttributes = "";

			// igl_des
			$indicador_global->igl_des->ViewValue = $indicador_global->igl_des->CurrentValue;
			$indicador_global->igl_des->CssStyle = "";
			$indicador_global->igl_des->CssClass = "";
			$indicador_global->igl_des->ViewCustomAttributes = "";

			// igl_def
			$indicador_global->igl_def->ViewValue = $indicador_global->igl_def->CurrentValue;
			$indicador_global->igl_def->CssStyle = "";
			$indicador_global->igl_def->CssClass = "";
			$indicador_global->igl_def->ViewCustomAttributes = "";

			// igl_mca
			$indicador_global->igl_mca->ViewValue = $indicador_global->igl_mca->CurrentValue;
			$indicador_global->igl_mca->CssStyle = "";
			$indicador_global->igl_mca->CssClass = "";
			$indicador_global->igl_mca->ViewCustomAttributes = "";

			// igl_mve
			$indicador_global->igl_mve->ViewValue = $indicador_global->igl_mve->CurrentValue;
			$indicador_global->igl_mve->CssStyle = "";
			$indicador_global->igl_mve->CssClass = "";
			$indicador_global->igl_mve->ViewCustomAttributes = "";

			// igl_fue
			$indicador_global->igl_fue->ViewValue = $indicador_global->igl_fue->CurrentValue;
			$indicador_global->igl_fue->CssStyle = "";
			$indicador_global->igl_fue->CssClass = "";
			$indicador_global->igl_fue->ViewCustomAttributes = "";

			// igl_tip
			if (strval($indicador_global->igl_tip->CurrentValue) <> "") {
				switch ($indicador_global->igl_tip->CurrentValue) {
					case "1":
						$indicador_global->igl_tip->ViewValue = "Acumulable";
						break;
					case "0":
						$indicador_global->igl_tip->ViewValue = "No acumulable";
						break;
					default:
						$indicador_global->igl_tip->ViewValue = $indicador_global->igl_tip->CurrentValue;
				}
			} else {
				$indicador_global->igl_tip->ViewValue = NULL;
			}
			$indicador_global->igl_tip->CssStyle = "";
			$indicador_global->igl_tip->CssClass = "";
			$indicador_global->igl_tip->ViewCustomAttributes = "";

			// igl_cal
			if (strval($indicador_global->igl_cal->CurrentValue) <> "") {
				switch ($indicador_global->igl_cal->CurrentValue) {
					case "MAX":
						$indicador_global->igl_cal->ViewValue = "Maximo";
						break;
					case "MIN":
						$indicador_global->igl_cal->ViewValue = "Minimo";
						break;
					case "AVG":
						$indicador_global->igl_cal->ViewValue = "Promedio";
						break;
					case "SUM":
						$indicador_global->igl_cal->ViewValue = "Suma";
						break;
					default:
						$indicador_global->igl_cal->ViewValue = $indicador_global->igl_cal->CurrentValue;
				}
			} else {
				$indicador_global->igl_cal->ViewValue = NULL;
			}
			$indicador_global->igl_cal->CssStyle = "";
			$indicador_global->igl_cal->CssClass = "";
			$indicador_global->igl_cal->ViewCustomAttributes = "";

			// igl_ord
			$indicador_global->igl_ord->ViewValue = $indicador_global->igl_ord->CurrentValue;
			$indicador_global->igl_ord->ViewValue = ew_FormatNumber($indicador_global->igl_ord->ViewValue, 0, -2, 0, -2);
			$indicador_global->igl_ord->CssStyle = "";
			$indicador_global->igl_ord->CssClass = "";
			$indicador_global->igl_ord->ViewCustomAttributes = "";

			// igl_cod
			$indicador_global->igl_cod->HrefValue = "";
			$indicador_global->igl_cod->TooltipValue = "";

			// igl_uni_cod
			$indicador_global->igl_uni_cod->HrefValue = "";
			$indicador_global->igl_uni_cod->TooltipValue = "";

			// igl_nom
			$indicador_global->igl_nom->HrefValue = "";
			$indicador_global->igl_nom->TooltipValue = "";

			// igl_des
			$indicador_global->igl_des->HrefValue = "";
			$indicador_global->igl_des->TooltipValue = "";

			// igl_def
			$indicador_global->igl_def->HrefValue = "";
			$indicador_global->igl_def->TooltipValue = "";

			// igl_mca
			$indicador_global->igl_mca->HrefValue = "";
			$indicador_global->igl_mca->TooltipValue = "";

			// igl_mve
			$indicador_global->igl_mve->HrefValue = "";
			$indicador_global->igl_mve->TooltipValue = "";

			// igl_fue
			$indicador_global->igl_fue->HrefValue = "";
			$indicador_global->igl_fue->TooltipValue = "";

			// igl_tip
			$indicador_global->igl_tip->HrefValue = "";
			$indicador_global->igl_tip->TooltipValue = "";

			// igl_cal
			$indicador_global->igl_cal->HrefValue = "";
			$indicador_global->igl_cal->TooltipValue = "";

			// igl_ord
			$indicador_global->igl_ord->HrefValue = "";
			$indicador_global->igl_ord->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($indicador_global->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$indicador_global->Row_Rendered();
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
}
?>
