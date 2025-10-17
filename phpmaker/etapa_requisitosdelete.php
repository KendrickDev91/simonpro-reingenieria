<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "etapa_requisitosinfo.php" ?>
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
$etapa_requisitos_delete = new cetapa_requisitos_delete();
$Page =& $etapa_requisitos_delete;

// Page init
$etapa_requisitos_delete->Page_Init();

// Page main
$etapa_requisitos_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var etapa_requisitos_delete = new ew_Page("etapa_requisitos_delete");

// page properties
etapa_requisitos_delete.PageID = "delete"; // page ID
etapa_requisitos_delete.FormID = "fetapa_requisitosdelete"; // form ID
var EW_PAGE_ID = etapa_requisitos_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
etapa_requisitos_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
etapa_requisitos_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
etapa_requisitos_delete.ValidateRequired = false; // no JavaScript validation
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
if ($rs = $etapa_requisitos_delete->LoadRecordset())
	$etapa_requisitos_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($etapa_requisitos_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$etapa_requisitos_delete->Page_Terminate("etapa_requisitoslist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $etapa_requisitos->TableCaption() ?><br><br>
<a href="<?php echo $etapa_requisitos->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$etapa_requisitos_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="etapa_requisitos">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($etapa_requisitos_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $etapa_requisitos->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $etapa_requisitos->etr_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $etapa_requisitos->etr_pet_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $etapa_requisitos->etr_nom->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$etapa_requisitos_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$etapa_requisitos_delete->lRecCnt++;

	// Set row properties
	$etapa_requisitos->CssClass = "";
	$etapa_requisitos->CssStyle = "";
	$etapa_requisitos->RowAttrs = array();
	$etapa_requisitos->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$etapa_requisitos_delete->LoadRowValues($rs);

	// Render row
	$etapa_requisitos_delete->RenderRow();
?>
	<tr<?php echo $etapa_requisitos->RowAttributes() ?>>
		<td<?php echo $etapa_requisitos->etr_cod->CellAttributes() ?>>
<div<?php echo $etapa_requisitos->etr_cod->ViewAttributes() ?>><?php echo $etapa_requisitos->etr_cod->ListViewValue() ?></div></td>
		<td<?php echo $etapa_requisitos->etr_pet_cod->CellAttributes() ?>>
<div<?php echo $etapa_requisitos->etr_pet_cod->ViewAttributes() ?>><?php echo $etapa_requisitos->etr_pet_cod->ListViewValue() ?></div></td>
		<td<?php echo $etapa_requisitos->etr_nom->CellAttributes() ?>>
<div<?php echo $etapa_requisitos->etr_nom->ViewAttributes() ?>><?php echo $etapa_requisitos->etr_nom->ListViewValue() ?></div></td>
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
$etapa_requisitos_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class cetapa_requisitos_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'etapa_requisitos';

	// Page object name
	var $PageObjName = 'etapa_requisitos_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $etapa_requisitos;
		if ($etapa_requisitos->UseTokenInUrl) $PageUrl .= "t=" . $etapa_requisitos->TableVar . "&"; // Add page token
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
		global $objForm, $etapa_requisitos;
		if ($etapa_requisitos->UseTokenInUrl) {
			if ($objForm)
				return ($etapa_requisitos->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($etapa_requisitos->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cetapa_requisitos_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (etapa_requisitos)
		$GLOBALS["etapa_requisitos"] = new cetapa_requisitos();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'etapa_requisitos', TRUE);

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
		global $etapa_requisitos;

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
		global $Language, $etapa_requisitos;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["etr_cod"] <> "") {
			$etapa_requisitos->etr_cod->setQueryStringValue($_GET["etr_cod"]);
			if (!is_numeric($etapa_requisitos->etr_cod->QueryStringValue))
				$this->Page_Terminate("etapa_requisitoslist.php"); // Prevent SQL injection, exit
			$sKey .= $etapa_requisitos->etr_cod->QueryStringValue;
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
			$this->Page_Terminate("etapa_requisitoslist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("etapa_requisitoslist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`etr_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in etapa_requisitos class, etapa_requisitosinfo.php

		$etapa_requisitos->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$etapa_requisitos->CurrentAction = $_POST["a_delete"];
		} else {
			$etapa_requisitos->CurrentAction = "I"; // Display record
		}
		switch ($etapa_requisitos->CurrentAction) {
			case "D": // Delete
				$etapa_requisitos->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($etapa_requisitos->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $etapa_requisitos;
		$DeleteRows = TRUE;
		$sWrkFilter = $etapa_requisitos->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in etapa_requisitos class, etapa_requisitosinfo.php

		$etapa_requisitos->CurrentFilter = $sWrkFilter;
		$sSql = $etapa_requisitos->SQL();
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
				$DeleteRows = $etapa_requisitos->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['etr_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($etapa_requisitos->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($etapa_requisitos->CancelMessage <> "") {
				$this->setMessage($etapa_requisitos->CancelMessage);
				$etapa_requisitos->CancelMessage = "";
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
				$etapa_requisitos->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $etapa_requisitos;

		// Call Recordset Selecting event
		$etapa_requisitos->Recordset_Selecting($etapa_requisitos->CurrentFilter);

		// Load List page SQL
		$sSql = $etapa_requisitos->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$etapa_requisitos->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $etapa_requisitos;
		$sFilter = $etapa_requisitos->KeyFilter();

		// Call Row Selecting event
		$etapa_requisitos->Row_Selecting($sFilter);

		// Load SQL based on filter
		$etapa_requisitos->CurrentFilter = $sFilter;
		$sSql = $etapa_requisitos->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$etapa_requisitos->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $etapa_requisitos;
		$etapa_requisitos->etr_cod->setDbValue($rs->fields('etr_cod'));
		$etapa_requisitos->etr_pet_cod->setDbValue($rs->fields('etr_pet_cod'));
		$etapa_requisitos->etr_nom->setDbValue($rs->fields('etr_nom'));
		$etapa_requisitos->etr_obs->setDbValue($rs->fields('etr_obs'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $etapa_requisitos;

		// Initialize URLs
		// Call Row_Rendering event

		$etapa_requisitos->Row_Rendering();

		// Common render codes for all row types
		// etr_cod

		$etapa_requisitos->etr_cod->CellCssStyle = ""; $etapa_requisitos->etr_cod->CellCssClass = "";
		$etapa_requisitos->etr_cod->CellAttrs = array(); $etapa_requisitos->etr_cod->ViewAttrs = array(); $etapa_requisitos->etr_cod->EditAttrs = array();

		// etr_pet_cod
		$etapa_requisitos->etr_pet_cod->CellCssStyle = ""; $etapa_requisitos->etr_pet_cod->CellCssClass = "";
		$etapa_requisitos->etr_pet_cod->CellAttrs = array(); $etapa_requisitos->etr_pet_cod->ViewAttrs = array(); $etapa_requisitos->etr_pet_cod->EditAttrs = array();

		// etr_nom
		$etapa_requisitos->etr_nom->CellCssStyle = ""; $etapa_requisitos->etr_nom->CellCssClass = "";
		$etapa_requisitos->etr_nom->CellAttrs = array(); $etapa_requisitos->etr_nom->ViewAttrs = array(); $etapa_requisitos->etr_nom->EditAttrs = array();
		if ($etapa_requisitos->RowType == EW_ROWTYPE_VIEW) { // View row

			// etr_cod
			$etapa_requisitos->etr_cod->ViewValue = $etapa_requisitos->etr_cod->CurrentValue;
			$etapa_requisitos->etr_cod->CssStyle = "";
			$etapa_requisitos->etr_cod->CssClass = "";
			$etapa_requisitos->etr_cod->ViewCustomAttributes = "";

			// etr_pet_cod
			if (strval($etapa_requisitos->etr_pet_cod->CurrentValue) <> "") {
				$sFilterWrk = "`pet_cod` = " . ew_AdjustSql($etapa_requisitos->etr_pet_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `pet_nom` FROM `proceso_etapa`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$etapa_requisitos->etr_pet_cod->ViewValue = $rswrk->fields('pet_nom');
					$rswrk->Close();
				} else {
					$etapa_requisitos->etr_pet_cod->ViewValue = $etapa_requisitos->etr_pet_cod->CurrentValue;
				}
			} else {
				$etapa_requisitos->etr_pet_cod->ViewValue = NULL;
			}
			$etapa_requisitos->etr_pet_cod->CssStyle = "";
			$etapa_requisitos->etr_pet_cod->CssClass = "";
			$etapa_requisitos->etr_pet_cod->ViewCustomAttributes = "";

			// etr_nom
			$etapa_requisitos->etr_nom->ViewValue = $etapa_requisitos->etr_nom->CurrentValue;
			$etapa_requisitos->etr_nom->CssStyle = "";
			$etapa_requisitos->etr_nom->CssClass = "";
			$etapa_requisitos->etr_nom->ViewCustomAttributes = "";

			// etr_cod
			$etapa_requisitos->etr_cod->HrefValue = "";
			$etapa_requisitos->etr_cod->TooltipValue = "";

			// etr_pet_cod
			$etapa_requisitos->etr_pet_cod->HrefValue = "";
			$etapa_requisitos->etr_pet_cod->TooltipValue = "";

			// etr_nom
			$etapa_requisitos->etr_nom->HrefValue = "";
			$etapa_requisitos->etr_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($etapa_requisitos->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$etapa_requisitos->Row_Rendered();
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
