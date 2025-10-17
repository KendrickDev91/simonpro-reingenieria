<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "paisinfo.php" ?>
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
$pais_delete = new cpais_delete();
$Page =& $pais_delete;

// Page init
$pais_delete->Page_Init();

// Page main
$pais_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var pais_delete = new ew_Page("pais_delete");

// page properties
pais_delete.PageID = "delete"; // page ID
pais_delete.FormID = "fpaisdelete"; // form ID
var EW_PAGE_ID = pais_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
pais_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
pais_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
pais_delete.ValidateRequired = false; // no JavaScript validation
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
if ($rs = $pais_delete->LoadRecordset())
	$pais_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($pais_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$pais_delete->Page_Terminate("paislist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $pais->TableCaption() ?><br><br>
<a href="<?php echo $pais->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$pais_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="pais">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($pais_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $pais->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $pais->pai_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $pais->pai_nom->FldCaption() ?></td>
		<td valign="top"><?php echo $pais->pai_abr->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$pais_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$pais_delete->lRecCnt++;

	// Set row properties
	$pais->CssClass = "";
	$pais->CssStyle = "";
	$pais->RowAttrs = array();
	$pais->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$pais_delete->LoadRowValues($rs);

	// Render row
	$pais_delete->RenderRow();
?>
	<tr<?php echo $pais->RowAttributes() ?>>
		<td<?php echo $pais->pai_cod->CellAttributes() ?>>
<div<?php echo $pais->pai_cod->ViewAttributes() ?>><?php echo $pais->pai_cod->ListViewValue() ?></div></td>
		<td<?php echo $pais->pai_nom->CellAttributes() ?>>
<div<?php echo $pais->pai_nom->ViewAttributes() ?>><?php echo $pais->pai_nom->ListViewValue() ?></div></td>
		<td<?php echo $pais->pai_abr->CellAttributes() ?>>
<div<?php echo $pais->pai_abr->ViewAttributes() ?>><?php echo $pais->pai_abr->ListViewValue() ?></div></td>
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
$pais_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class cpais_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'pais';

	// Page object name
	var $PageObjName = 'pais_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $pais;
		if ($pais->UseTokenInUrl) $PageUrl .= "t=" . $pais->TableVar . "&"; // Add page token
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
		global $objForm, $pais;
		if ($pais->UseTokenInUrl) {
			if ($objForm)
				return ($pais->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($pais->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cpais_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (pais)
		$GLOBALS["pais"] = new cpais();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'pais', TRUE);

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
		global $pais;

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
		global $Language, $pais;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["pai_cod"] <> "") {
			$pais->pai_cod->setQueryStringValue($_GET["pai_cod"]);
			if (!is_numeric($pais->pai_cod->QueryStringValue))
				$this->Page_Terminate("paislist.php"); // Prevent SQL injection, exit
			$sKey .= $pais->pai_cod->QueryStringValue;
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
			$this->Page_Terminate("paislist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("paislist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`pai_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in pais class, paisinfo.php

		$pais->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$pais->CurrentAction = $_POST["a_delete"];
		} else {
			$pais->CurrentAction = "I"; // Display record
		}
		switch ($pais->CurrentAction) {
			case "D": // Delete
				$pais->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($pais->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $pais;
		$DeleteRows = TRUE;
		$sWrkFilter = $pais->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in pais class, paisinfo.php

		$pais->CurrentFilter = $sWrkFilter;
		$sSql = $pais->SQL();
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
				$DeleteRows = $pais->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['pai_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($pais->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($pais->CancelMessage <> "") {
				$this->setMessage($pais->CancelMessage);
				$pais->CancelMessage = "";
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
				$pais->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $pais;

		// Call Recordset Selecting event
		$pais->Recordset_Selecting($pais->CurrentFilter);

		// Load List page SQL
		$sSql = $pais->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$pais->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $pais;
		$sFilter = $pais->KeyFilter();

		// Call Row Selecting event
		$pais->Row_Selecting($sFilter);

		// Load SQL based on filter
		$pais->CurrentFilter = $sFilter;
		$sSql = $pais->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$pais->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $pais;
		$pais->pai_cod->setDbValue($rs->fields('pai_cod'));
		$pais->pai_nom->setDbValue($rs->fields('pai_nom'));
		$pais->pai_abr->setDbValue($rs->fields('pai_abr'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $pais;

		// Initialize URLs
		// Call Row_Rendering event

		$pais->Row_Rendering();

		// Common render codes for all row types
		// pai_cod

		$pais->pai_cod->CellCssStyle = ""; $pais->pai_cod->CellCssClass = "";
		$pais->pai_cod->CellAttrs = array(); $pais->pai_cod->ViewAttrs = array(); $pais->pai_cod->EditAttrs = array();

		// pai_nom
		$pais->pai_nom->CellCssStyle = ""; $pais->pai_nom->CellCssClass = "";
		$pais->pai_nom->CellAttrs = array(); $pais->pai_nom->ViewAttrs = array(); $pais->pai_nom->EditAttrs = array();

		// pai_abr
		$pais->pai_abr->CellCssStyle = ""; $pais->pai_abr->CellCssClass = "";
		$pais->pai_abr->CellAttrs = array(); $pais->pai_abr->ViewAttrs = array(); $pais->pai_abr->EditAttrs = array();
		if ($pais->RowType == EW_ROWTYPE_VIEW) { // View row

			// pai_cod
			$pais->pai_cod->ViewValue = $pais->pai_cod->CurrentValue;
			$pais->pai_cod->CssStyle = "";
			$pais->pai_cod->CssClass = "";
			$pais->pai_cod->ViewCustomAttributes = "";

			// pai_nom
			$pais->pai_nom->ViewValue = $pais->pai_nom->CurrentValue;
			$pais->pai_nom->CssStyle = "";
			$pais->pai_nom->CssClass = "";
			$pais->pai_nom->ViewCustomAttributes = "";

			// pai_abr
			$pais->pai_abr->ViewValue = $pais->pai_abr->CurrentValue;
			$pais->pai_abr->CssStyle = "";
			$pais->pai_abr->CssClass = "";
			$pais->pai_abr->ViewCustomAttributes = "";

			// pai_cod
			$pais->pai_cod->HrefValue = "";
			$pais->pai_cod->TooltipValue = "";

			// pai_nom
			$pais->pai_nom->HrefValue = "";
			$pais->pai_nom->TooltipValue = "";

			// pai_abr
			$pais->pai_abr->HrefValue = "";
			$pais->pai_abr->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($pais->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$pais->Row_Rendered();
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
